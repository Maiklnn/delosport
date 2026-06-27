<?php
defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT . '/helpers');

// Create shortcuts to some parameters.
$params  = $this->item->params;
$images  = json_decode($this->item->images);
$urls    = json_decode($this->item->urls);
$canEdit = $params->get('access-edit');
$user    = JFactory::getUser();
$info    = $params->get('info_block_position', 0);
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));
$publishDate  = JHtml::_('date', $this->item->created, 'd.m.Y');
$assocParam = (JLanguageAssociations::isEnabled() && $params->get('show_associations'));
JHtml::_('behavior.caption');

// Получение значений полей с ID 51 и 52
$field51 = $this->item->jcfields['51']->value;
$field52 = $this->item->jcfields['52']->value;
$field53 = $this->item->jcfields['53']->value;
?>
<?php if (strlen($this->item->text) > 10): ?>
<div class="container">
    <div class="article_page">
        <div class="row">
            <div class="col-12">
                <?php if($params->get('show_publish_date')): ?>
                <div class="date"><?php echo $publishDate; ?></div>
                <?php endif; ?>
                <?php if($params->get('show_title')): ?>
                <h1><?php echo $this->escape($this->item->title); ?></h1>
                <?php endif; ?>                
            </div>
        </div>
        <div class="row">
            <?php if (!empty($images->image_intro)): ?>
            <div class="col-12">
                <img class="image_intro" src="<?php echo $images->image_intro; ?>" alt="<?php echo $this->escape($this->item->title); ?>" />
            </div>
            <?php endif; ?>
            <div class="col-12">
                <?php echo $this->item->text; ?>
            </div>
        </div>
        <div class="row">
    <div class="col-12">
        <!-- Проверка значения поля 51 и вывод ссылки, если значение равно "Да" -->
        <?php if ($field51 == 'Да'): ?>
            <a class="button <?php echo htmlspecialchars($field52, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo empty($field53) ? 'Узнать больше' : htmlspecialchars($field53, ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endif; ?>
    </div>
</div>

        <?php if($params->get('show_item_navigation')): ?>
        <div class="row">
            <div class="col-12 col-xl-10">
                <div class="article_paging">
                    <?php echo $this->item->pagination; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
