

<?php
defined('_JEXEC') or die;
JHtml::addIncludePath(JPATH_COMPONENT . '/helpers');
JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
$context = 'com_content.article';
$article = $this->item;
$fields = FieldsHelper::getFields($context, $article, true);
$params  = $this->item->params;
$images  = json_decode($this->item->images);
$image   = $images->image_intro;
$title   = $this->item->title;
$urls    = json_decode($this->item->urls);
$canEdit = $params->get('access-edit');
$user    = JFactory::getUser();
$info    = $params->get('info_block_position', 0);
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));
$date       = JHtml::_('date', $this->item->displayDate, 'd.m.Y');
$secid = $this->item->catid;
$category = JCategories::getInstance('Content')->get($secid);
$cat_img = $category->getParams()->get('image');
$cat_title = $this->item->category_title;
$cat_text = $category->description;
$model = JModelLegacy::getInstance('Articles', 'ContentModel', array('ignore_request' => true));
$model->setState('params', JFactory::getApplication()->getParams());
$model->setState('filter.category_id', $secid);
$articles = $model->getItems();
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));
JHtml::_('behavior.caption');
?>
<div class="cat_cover container" >
  <div class="article_page">

  
  <h1>Стоимость</h1>
<? echo $this->item->text; ?>
</div>
</div>