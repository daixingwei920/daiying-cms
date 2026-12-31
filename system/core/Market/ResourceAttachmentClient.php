<?php
declare(strict_types=1);
namespace Cms\Core\Market;

use Cms\Core\Update\SignatureVerifier;
use Throwable;

/** Dedicated, signed, non-installable resource delivery; no package installer or URL from a remote payload. */
final class ResourceAttachmentClient
{
    private const LIMIT = 500000000;
    private readonly string $base;
    public function __construct(string $baseUrl, private readonly string $publicKey, private readonly string $keyId, private readonly string $privateDir, private readonly string $siteToken = '')
    {
        $u=parse_url($baseUrl);$scheme=(string)($u['scheme']??'');$host=(string)($u['host']??'');
        if($host===''||isset($u['user'],$u['pass'])||isset($u['query'])||isset($u['fragment'])||($scheme!=='https'&&!($scheme==='http'&&in_array($host,['127.0.0.1','localhost','::1'],true))))throw new MarketException('Resource market URL is not configured safely.');
        if(isset($u['user'])||isset($u['pass'])||strpbrk($baseUrl,"\r\n")!==false||strpbrk($siteToken,"\r\n")!==false)throw new MarketException('Invalid market configuration.');
        $this->base=rtrim($baseUrl,'/');
    }
    /** @return array<string,mixed> */
    public function retrieve(string $parentPackageId,string $attachmentId,string $productId,string $version,string $parentSha,string $siteId,string $licenseKey): array
    {
        if(!preg_match('/\Ares_[0-9a-f]{32}\z/D',$attachmentId)||!preg_match('/\A[0-9a-f]{64}\z/D',$parentSha)||$siteId===''||strpbrk($siteId,"\r\n")!==false||strlen($siteId)>200||$licenseKey==='')throw new MarketException('Resource authorization requires the selected release and an active site license.');
        $request=http_build_query(['parent_package_id'=>$parentPackageId,'attachment_id'=>$attachmentId,'site_id'=>$siteId,'license_key'=>$licenseKey]);
        $auth=$this->authorize($request);$r=$this->verifiedDescriptor($auth,$parentPackageId,$attachmentId,$productId,$version,$parentSha);
        $token=(string)($auth['token']??'');$expires=strtotime((string)($auth['expires_at']??''));
        if(!preg_match('/\A[0-9a-f]{48}\z/D',$token)||$expires===false||$expires<=time())throw new MarketException('Resource authorization expired.');
        if(!is_dir($this->privateDir)&&!mkdir($this->privateDir,0700,true)&&!is_dir($this->privateDir))throw new MarketException('Private resource storage unavailable.');
        if(is_link($this->privateDir))throw new MarketException('Private resource storage unavailable.');
        $path=rtrim($this->privateDir,'/').'/resource-'.$attachmentId.'-'.bin2hex(random_bytes(8)).'.zip';$out=fopen($path,'xb');if(!is_resource($out))throw new MarketException('Private resource storage unavailable.');chmod($path,0600);
        $length=0;$h=hash_init('sha256');$ch=curl_init($this->base.'/api/market/attachments/'.$attachmentId.'/download');
        if($ch===false){fclose($out);unlink($path);throw new MarketException('Resource transport unavailable.');}
        $ok=false;
        try{
            curl_setopt_array($ch,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>15,CURLOPT_TIMEOUT=>900,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$token,'X-Daiying-Site-Id: '.$siteId,'Accept: application/zip'],CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use(&$length,$r,$h,$out):int{$n=strlen($chunk);$length+=$n;if($length>$r['size_bytes']||$length>self::LIMIT)return 0;hash_update($h,$chunk);return fwrite($out,$chunk)===$n?$n:0;}]);
            if(curl_exec($ch)!==true||(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE)!==200||$length!==$r['size_bytes']||!hash_equals($r['sha256'],hash_final($h))||!fflush($out))throw new MarketException('Resource transfer or integrity verification failed. Request a new authorization before retry.');
            $ok=true;return ['path'=>$path,'display_name'=>$r['display_name'],'size_bytes'=>$length,'sha256'=>$r['sha256'],'attachment_id'=>$attachmentId];
        }finally{curl_close($ch);fclose($out);if(!$ok)unlink($path);}
    }
    private function authorize(string $body): array
    {
        if(!extension_loaded('curl'))throw new MarketException('Resource transport requires cURL.');
        $ch=curl_init($this->base.'/api/market/attachment-authorizations');if($ch===false)throw new MarketException('Resource transport unavailable.');
        $reply='';$headers=['Content-Type: application/x-www-form-urlencoded','Accept: application/json'];if($this->siteToken!=='')$headers[]='Authorization: Bearer '.$this->siteToken;
        try{curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$body,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>30,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_HTTPHEADER=>$headers,CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use(&$reply):int{if(strlen($reply)+strlen($chunk)>1048576)return 0;$reply.=$chunk;return strlen($chunk);}]);
            if(curl_exec($ch)!==true||(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE)!==200)throw new MarketException('Resource authorization was not granted.');
            $json=json_decode($reply,true,64,JSON_THROW_ON_ERROR);if(!is_array($json)||isset($json['error']))throw new MarketException('Resource authorization was not granted.');return $json;
        }catch(Throwable){throw new MarketException('Resource authorization was not granted.');}finally{curl_close($ch);}
    }
    /** @return array<string,mixed> */
    public function verifiedDescriptor(array $auth,string $parentPackageId,string $attachmentId,string $productId,string $version,string $parentSha): array
    {
        $r=$auth['resource']??null;$sig=$auth['release_signature']??null;$payload=$sig['payload']??null;
        if(!is_array($r)||!is_array($sig)||!is_array($payload)||($auth['parent_package_id']??null)!==$parentPackageId||($payload['package_id']??null)!==$parentPackageId||($payload['product_id']??null)!==$productId||($payload['version']??null)!==$version||($payload['sha256']??null)!==$parentSha||($r['parent_sha256']??null)!==$parentSha||($r['attachment_id']??null)!==$attachmentId||($r['kind']??null)!=='resource_zip'||!in_array($r,(array)($payload['resource_attachments']??[]),true)||!is_int($r['size_bytes']??null)||$r['size_bytes']<1||$r['size_bytes']>self::LIMIT||!is_int($r['expanded_bytes']??null)||$r['expanded_bytes']<1||$r['expanded_bytes']>self::LIMIT||!is_string($r['sha256']??null)||!preg_match('/\A[0-9a-f]{64}\z/D',$r['sha256'])||($sig['algorithm']??'')!=='ed25519')throw new MarketException('Resource manifest does not match the selected release.');
        $key=base64_decode($this->publicKey,true);$actualKeyId=is_string($key)?substr(hash('sha256',$key),0,16):'';$kid=(string)($sig['key_id']??'');
        if($actualKeyId===''||!hash_equals($actualKeyId,$kid)||($this->keyId!==''&&!hash_equals($this->keyId,$kid)))throw new MarketException('Resource signing identity is not trusted.');
        $json=json_encode($payload,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$s=base64_decode((string)($sig['signature']??''),true);
        if(!is_string($s)||!hash_equals((string)($sig['payload_sha256']??''),hash('sha256',$json))||!(new SignatureVerifier($this->publicKey))->verify($json,$s,$kid))throw new MarketException('Resource manifest signature is invalid.');return $r;
    }
}
