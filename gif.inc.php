<?php
/**
 * PukiWiki gif plugin
 * 
 * &gif("Diamond.png, Iron Bar.png",80x80,1000, アイテム一覧);
 * &gif("ファイル名1, ファイル名2", サイズxサイズ, 間隔(ms, 任意), 画像参照ページ(任意))
 */

function plugin_gif_convert()
{
    global $vars, $script;
    $args = func_get_args();

    if (empty($args) || !isset($args[0]) || trim($args[0]) === '') {
        return '<span style="color:red;">[gif error: no files]</span>';
    }

    $files_raw = trim($args[0], "\"'[] ");
    $files = [];
    foreach (explode(',', $files_raw) as $f) {
        $f = trim($f);
        if ($f !== '') {
            $files[] = $f;
        }
    }

    if (empty($files)) {
        return '<span style="color:red;">[gif error: empty list]</span>';
    }

    $size_raw = isset($args[1]) && trim($args[1]) !== '' ? trim($args[1]) : 'auto';
    $ms_raw   = isset($args[2]) && trim($args[2]) !== '' ? trim($args[2]) : '1000';
    $from_raw = isset($args[3]) && trim($args[3]) !== '' ? trim($args[3]) : '';

    $width = 'auto';
    $height = 'auto';
    if (strpos(strtolower($size_raw), 'x') !== false) {
        $size_parts = explode('x', strtolower($size_raw));
        $w = isset($size_parts[0]) ? trim($size_parts[0]) : 'auto';
        $h = isset($size_parts[1]) ? trim($size_parts[1]) : 'auto';
        $width  = is_numeric($w) ? $w . 'px' : $w;
        $height = is_numeric($h) ? $h . 'px' : $h;
    } elseif ($size_raw !== 'auto' && $size_raw !== '') {
        $width  = is_numeric($size_raw) ? $size_raw . 'px' : $size_raw;
        $height = 'auto';
    }

    $interval = is_numeric($ms_raw) ? (int)$ms_raw : 1000;

    $image_urls = [];
    foreach ($files as $file) {
        $this_page = ($from_raw !== '') ? $from_raw : $vars['page'];
        $this_file = $file;

        if (strpos($file, '/') !== false && !preg_match('/^(https?:\/\/|\.\/|\.\.\/|\/)/i', $file)) {
            $parts = explode('/', $file);
            $this_file = array_pop($parts);
            $this_page = implode('/', $parts);
        }

        if (preg_match('/^(https?:\/\/|\.\/|\.\.\/|\/)/i', $file)) {
            $image_urls[] = $file;
        } else {
            $image_urls[] = $script . '?plugin=attach&pcmd=open&file=' . rawurlencode($this_file) . '&refer=' . rawurlencode($this_page);
        }
    }

    $first_url_html = htmlspecialchars($image_urls[0], ENT_QUOTES, 'UTF-8');
    $json_urls = json_encode($image_urls);
    $unique_id = 'mgif_b_' . md5(uniqid(rand(), true));

    $html = '<div style="display:block;margin:1em auto;text-align:center;width:' . $width . ';height:' . $height . ';overflow:hidden;">' .
            '<img id="' . $unique_id . '" src="' . $first_url_html . '" alt="GIF" style="width:100%;height:100%;object-fit:contain;border-radius:4px;">' .
            '</div>' .
            '<script>' .
            '(function(){' .
            'const imgs=' . $json_urls . ';' .
            'const iv=' . $interval . ';' .
            'const el=document.getElementById("' . $unique_id . '");' .
            'let idx=0;' .
            'imgs.forEach(s=>{const i=new Image();i.src=s;});' .
            'if(imgs.length>1){' .
            'setInterval(()=>{idx=(idx+1)%imgs.length;el.src=imgs[idx];},iv);' .
            '}' .
            '})();' .
            '</script>';

    return $html;
}

function plugin_gif_inline()
{
    global $vars, $script;
    $args = func_get_args();

    if (empty($args) || !isset($args[0]) || trim($args[0]) === '') {
        return ' [gif error: no files] ';
    }

    $files_raw = trim($args[0], "\"'[] ");
    $files = [];
    foreach (explode(',', $files_raw) as $f) {
        $f = trim($f);
        if ($f !== '') {
            $files[] = $f;
        }
    }

    if (empty($files)) {
        return ' [gif error: empty list] ';
    }

    $size_raw = isset($args[1]) && trim($args[1]) !== '' ? trim($args[1]) : 'auto';
    $ms_raw   = isset($args[2]) && trim($args[2]) !== '' ? trim($args[2]) : '1000';
    $from_raw = isset($args[3]) && trim($args[3]) !== '' ? trim($args[3]) : '';

    $width = 'auto';
    $height = 'auto';
    if (strpos(strtolower($size_raw), 'x') !== false) {
        $size_parts = explode('x', strtolower($size_raw));
        $w = isset($size_parts[0]) ? trim($size_parts[0]) : 'auto';
        $h = isset($size_parts[1]) ? trim($size_parts[1]) : 'auto';
        $width  = is_numeric($w) ? $w . 'px' : $w;
        $height = is_numeric($h) ? $h . 'px' : $h;
    } elseif ($size_raw !== 'auto' && $size_raw !== '') {
        $width  = is_numeric($size_raw) ? $size_raw . 'px' : $size_raw;
        $height = 'auto';
    }

    $interval = is_numeric($ms_raw) ? (int)$ms_raw : 1000;

    $image_urls = [];
    foreach ($files as $file) {
        $this_page = ($from_raw !== '') ? $from_raw : $vars['page'];
        $this_file = $file;

        if (strpos($file, '/') !== false && !preg_match('/^(https?:\/\/|\.\/|\.\.\/|\/)/i', $file)) {
            $parts = explode('/', $file);
            $this_file = array_pop($parts);
            $this_page = implode('/', $parts);
        }

        if (preg_match('/^(https?:\/\/|\.\/|\.\.\/|\/)/i', $file)) {
            $image_urls[] = $file;
        } else {
            $image_urls[] = $script . '?plugin=attach&pcmd=open&file=' . rawurlencode($this_file) . '&refer=' . rawurlencode($this_page);
        }
    }

    $first_url_html = htmlspecialchars($image_urls[0], ENT_QUOTES, 'UTF-8');
    $json_urls = json_encode($image_urls);
    $unique_id = 'mgif_i_' . md5(uniqid(rand(), true));

    $html = '<span style="display:inline-block;vertical-align:middle;margin:0 4px;width:' . $width . ';height:' . $height . ';overflow:hidden;">' .
            '<img id="' . $unique_id . '" src="' . $first_url_html . '" alt="GIF" style="width:100%;height:100%;object-fit:contain;border-radius:4px;">' .
            '</span>' .
            '<script>' .
            '(function(){' .
            'const imgs=' . $json_urls . ';' .
            'const iv=' . $interval . ';' .
            'const el=document.getElementById("' . $unique_id . '");' .
            'let idx=0;' .
            'imgs.forEach(s=>{const i=new Image();i.src=s;});' .
            'if(imgs.length>1){' .
            'setInterval(()=>{idx=(idx+1)%imgs.length;el.src=imgs[idx];},iv);' .
            '}' .
            '})();' .
            '</script>';

    return $html;
}