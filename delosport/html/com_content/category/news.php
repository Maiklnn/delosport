<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_content
 *
 * @copyright   Copyright (C) 2005 - 2018 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT . '/helpers');

$dispatcher = JEventDispatcher::getInstance();

$this->category->text = $this->category->description;
$dispatcher->trigger('onContentPrepare', array($this->category->extension . '.categories', &$this->category, &$this->params, 0));
$this->category->description = $this->category->text;

$results = $dispatcher->trigger('onContentAfterTitle', array($this->category->extension . '.categories', &$this->category, &$this->params, 0));
$afterDisplayTitle = trim(implode("\n", $results));

$results = $dispatcher->trigger('onContentBeforeDisplay', array($this->category->extension . '.categories', &$this->category, &$this->params, 0));
$beforeDisplayContent = trim(implode("\n", $results));

$results = $dispatcher->trigger('onContentAfterDisplay', array($this->category->extension . '.categories', &$this->category, &$this->params, 0));
$afterDisplayContent = trim(implode("\n", $results));

?>
<div class="container">
    <div class="article_page">
        <div class="row">
            <div class="col-12">
                <h1> <?php echo $this->escape($this->params->get('page_heading')); ?> </h1>
            </div>
        </div>   
        <div class="row">
            <?php foreach ($this->intro_items as $key => &$item) : ?>
					<?php
					$this->item = &$item;
					echo $this->loadTemplate('item');
					?>
			<?php endforeach; ?>		
        </div>
        <div class="row">
            <div class="col-12">
                <div class="pagination">
        			<?php echo $this->pagination->getPagesLinks(); ?> </div>
                </div>
        </div>
    </div>
</div>