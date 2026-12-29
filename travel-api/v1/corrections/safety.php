<?php
declare(strict_types=1);
if(!defined('TML_INBOX') && !defined('TML_MCP')){http_response_code(404);exit;}

// Check before a preview echoes text or either transport writes to the inbox.
function travel_content_error(string $note,string $locator,string $url):?string {
    $text=$note."\n".$locator;
    if(preg_match('~(?:https?://|www\.|[\w.+-]+@[\w.-]+\.[a-z]{2,}|\b(?:passport|booking reference|api[_ -]?key|password)\s*[:=]|(?:护照号|密码|订单号)\s*[:：])~iu',$text))
        return 'Remove personal details, credentials and embedded links. Use the source field for a public law or customs URL.';
    if(preg_match('~(?:\bbuy now\b|\bdiscount code\b|\bwholesale price\b|\bcontact (?:us|me) (?:to buy|for orders)\b|扫码下单|立即购买|代购联系|优惠码)~iu',$text))
        return 'Only regulatory corrections are accepted. Remove promotions and purchase offers.';
    $parts=parse_url($url);
    if(!$parts || !filter_var($url,FILTER_VALIDATE_URL) || ($parts['scheme']??'')!=='https'
        || !str_contains($parts['host']??'','.') || filter_var($parts['host'],FILTER_VALIDATE_IP)
        || isset($parts['user']) || isset($parts['port']) || strlen($url)>2048)
        return 'Use a public HTTPS source URL without credentials.';
    $decoded=rawurldecode($url);
    if(preg_match('~(?:[?&#;](?:[a-z0-9_-]*(?:token|signature|password|secret)|key|api_key|auth|sig|email|session(?:id)?)=|[\w.+-]+@[\w.-]+\.[a-z]{2,}|[\x00-\x1f])~i',$decoded))
        return 'Remove personal details, access tokens and private parameters from the source URL.';
    return null;
}
