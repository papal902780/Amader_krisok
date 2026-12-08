<?php
// RSS Feeds Array (বাংলাদেশ + আন্তর্জাতিক কৃষি / general news)
$feeds = [
    "বাংলাদেশ কৃষি (BBC Bangla)" =>
        "https://feeds.bbci.co.uk/bengali/rss.xml",

    "বাংলাদেশ সাধারণ নিউজ (Prothom Alo)" =>
        "https://www.prothomalo.com/rss/feed/বাংলাদেশ",

    "আন্তর্জাতিক নিউজ (BBC World)" =>
        "https://feeds.bbci.co.uk/news/world/rss.xml",


    "আন্তর্জাতিক নিউজ (Al Jazeera World)" =>
        "https://www.aljazeera.com/xml/rss/all.xml"
];
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>লাইভ কৃষি ও আন্তর্জাতিক সংবাদ</title>
<style>
body{
    font-family:Arial;
    background:#f4f8f4;
    margin:0;
    padding:20px;
}
h1{text-align:center;color:#2e7d32;}
.feed-box{
    background:#fff;
    padding:15px;
    margin-bottom:25px;
    border-radius:10px;
}
.feed-box h2{
    color:#1b5e20;
    border-bottom:2px solid #c8e6c9;
    padding-bottom:5px;
}
.news{
    margin:10px 0;
    padding-bottom:8px;
    border-bottom:1px dashed #ccc;
}
.news a{
    text-decoration:none;
    color:#000;
    font-weight:bold;
}
.news a:hover{color:#2e7d32;}
.date{font-size:12px;color:#666;}
</style>
</head>
<body>

<h1> লাইভ কৃষি ও আন্তর্জাতিক সংবাদ</h1>

<?php
foreach($feeds as $title => $url){
    echo "<div class='feed-box'>";
    echo "<h2>$title</h2>";

    // Warning suppress
    $rss = @simplexml_load_file($url);

    if($rss){
        $count = 0;
        foreach($rss->channel->item as $item){
            if($count == 5) break; // প্রতিটি ফিড থেকে ৫টি নিউজ
            $news_title = $item->title;
            $news_link  = $item->link;
            $news_date  = isset($item->pubDate) ? $item->pubDate : "";

            echo "<div class='news'>";
            echo "<a href='{$news_link}' target='_blank'>".htmlspecialchars($news_title)."</a>";
            if($news_date) echo "<div class='date'>🕒 {$news_date}</div>";
            echo "</div>";

            $count++;
        }
    }else{
        echo "</p>";
    }

    echo "</div>";
}
?>

</body>
</html>
