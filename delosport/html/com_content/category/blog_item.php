<?php
defined('_JEXEC') or die;
$params = $this->item->params;
JHtml::addIncludePath(JPATH_COMPONENT . '/helpers/html');
$canEdit = $this->item->params->get('access-edit');
$info    = $params->get('info_block_position', 0);
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));

/* Item */
$title      = $this->item->title;
$image      = $this->item->images;
$image      = json_decode($image);
$image      = $image->image_intro;
// Предполагается, что $this->item->introtext содержит HTML с <div> тегами
$originalText = $this->item->introtext;

// Очищаем текст, сохраняя <div> теги
$cleanedText = strip_tags($originalText, '<div>');

// Разделяем текст на части, используя закрывающий тег </div> как разделитель
$parts = preg_split('/<\/div>/', $cleanedText);

// Фильтруем и обрабатываем каждую часть
$processedTexts = array();
foreach ($parts as $part) {
    // Удаляем открывающий <div>, если он есть, и обрезаем пробелы
    $part = trim(strip_tags($part));
    
    // Обрезаем текст до 160 символов, если он длиннее
    if (mb_strlen($part) > 160) {
        $part = mb_substr($part, 0, 160) . "...";
    }
    
    // Добавляем обработанный текст в массив, если он не пустой
    if (!empty($part)) {
        $processedTexts[] = $part;
    }
}

// Собираем все обработанные тексты обратно в одну строку с разделителем для вывода
$text = implode('<br>', $processedTexts);
$articleId  = $this->item->id;
$article    = JControllerLegacy::getInstance('Content')->getModel('Article')->getItem($articleId);
$link       = JRoute::_(ContentHelperRoute::getArticleRoute($articleId, $article->catid, $article->language));
$date       = JHtml::_('date', $this->item->displayDate, 'd.m.Y');
$columns    = $this->item->params->get('num_columns');
if ($columns == 0 or $columns == 1){
    $class  = "col-12"; 
}
if ($columns == 2){
    $class  = "col-12 col-xl-6"; 
}
if ($columns == 3){
    $class  = "col-12 col-xl-4"; 
}
if ($columns == 4){
    $class  = "col-12 col-xl-3"; 
}
if ($columns == 6){
    $class  = "col-12 col-xl-2"; 
}
?>
<div class="<? echo $class;?>">
    <a class="offer" href="<? echo $link?>">
        <div class="image" style="background-image:url('<? echo $image;?>')"></div>
        <? if($this->item->params->get('show_publish_date')==1){?>
		<div class="date"><? echo $date;?></div>	
		<? } ?>
        <div class="header"><h3><? echo $title;?></h3></div>
        <div class="text"><? echo $text;?></div>
    </a>
</div>

