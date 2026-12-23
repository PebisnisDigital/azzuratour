<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class AzzuraArticleHtml {
    // Rebuild from a strict allowlist, never return untrusted HTML.
    public static function clean(string $html): string {
        $doc=new DOMDocument('1.0','UTF-8');
        $doc->loadHTML('<?xml encoding="UTF-8"><html><body>'.$html.'</body></html>', LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);
        $body=$doc->getElementsByTagName('body')->item(0);
        $allowed=['p','h2','h3','h4','strong','em','u','s','b','i','blockquote','ul','ol','li','br','hr','a','img','table','thead','tbody','tfoot','tr','th','td','pre','code'];
        $drop=['script','style','iframe','object','embed','svg','math','template','form','input','button','textarea','select','noscript','link','meta','base','video','audio'];
        $out=new DOMDocument('1.0','UTF-8');$root=$out->createElement('div');$out->appendChild($root);
        $walk=function($node,$parent,$depth=0)use(&$walk,$out,$allowed,$drop){
            if($depth>50)return;
            if($node instanceof DOMText){$parent->appendChild($out->createTextNode($node->nodeValue));return;}
            if(!($node instanceof DOMElement))return;
            $tag=strtolower($node->tagName);if(in_array($tag,$drop,true))return;
            if(!in_array($tag,$allowed,true)){foreach($node->childNodes as $child)$walk($child,$parent,$depth+1);return;}
            if($tag==='img'){
                $src=$node->getAttribute('src');
                if(!preg_match('~^/images/([A-Za-z0-9_-]+\.(?:webp|jpg|jpeg|png|avif))$~D',$src,$m)||!AzzuraCms::imageExists($m[1]))return;
            }
            $el=$out->createElement($tag);
            if($tag==='a'){
                $href=trim($node->getAttribute('href'));
                if(!preg_match('/[\x00-\x20\x7f\\\\]/',$href)&&(preg_match('~^/(?!/)~',$href)||preg_match('~^https?://[^/]+~i',$href)||preg_match('~^#[A-Za-z0-9_-]+$~D',$href)))$el->setAttribute('href',$href);
            }
            if($tag==='img'){$el->setAttribute('src',$src);$el->setAttribute('alt',mb_substr($node->getAttribute('alt'),0,200));$el->setAttribute('loading','lazy');$el->setAttribute('decoding','async');}
            if(in_array($tag,['td','th'],true))foreach(['rowspan','colspan'] as $attr){$v=(int)$node->getAttribute($attr);if($v>1&&$v<=20)$el->setAttribute($attr,(string)$v);}
            if($tag==='ol'){$v=(int)$node->getAttribute('start');if($v>1&&$v<=10000)$el->setAttribute('start',(string)$v);}
            $parent->appendChild($el);foreach($node->childNodes as $child)$walk($child,$el,$depth+1);
        };
        if($body)foreach($body->childNodes as $n)$walk($n,$root);
        $result='';foreach($root->childNodes as $child)$result.=$out->saveHTML($child);
        return $result;
    }
    public static function plain(string $html):string {
        return trim(html_entity_decode(strip_tags(preg_replace('~</(?:p|h[234]|li|tr|blockquote|pre)>|<br\s*/?>~i',"\n",$html)),ENT_QUOTES|ENT_HTML5,'UTF-8'));
    }
    public static function files(string $html):array {
        preg_match_all('~<img\b[^>]*\bsrc="/images/([A-Za-z0-9_-]+\.(?:webp|jpg|jpeg|png|avif))"~i',$html,$m);
        return array_values(array_unique($m[1]??[]));
    }
}
