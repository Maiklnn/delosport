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
$text       = strip_tags($this->item->introtext);
if (strlen($text)>160){
    $text   = mb_substr($text,0,160)."...";
}
$articleId  = $this->item->id;
$article    = JControllerLegacy::getInstance('Content')->getModel('Article')->getItem($articleId);
$link       = JRoute::_(ContentHelperRoute::getArticleRoute($articleId, $article->catid, $article->language));
$date       = JHtml::_('date', $this->item->displayDate, 'd.m.Y');
?>
<div class="col-12 news_page">
    <div class="row">
        <div class="col-12 col-xl-1">
            <div class="date"><? echo $date;?></div>
        </div>
        <div class="col-12 col-xl-8">
            <a href="<? echo $link?>">
                <div class="header">
                    <h5><? echo $title;?></h5>
                </div>
            </a>    
                <div class="text"><? echo $text;?></div>    
        </div>
    </div>
</div>    