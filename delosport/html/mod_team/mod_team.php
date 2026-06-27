<?php
// No direct access
defined('_JEXEC') or die;

// Include the syndicate functions only once
require_once dirname(__FILE__) . '/helper.php';

$picture = $params->get('picture');
$fio = $params->get('fio');
$position = $params->get('position');
$options = $params->get('options', array());

require JModuleHelper::getLayoutPath('mod_team');
