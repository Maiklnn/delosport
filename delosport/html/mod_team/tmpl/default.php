<?php
// No direct access
defined('_JEXEC') or die;

// Output the content of the module
?>
<div class="custom-module">
    <img src="<?php echo htmlspecialchars($picture); ?>" alt="Picture">
    <h3><?php echo htmlspecialchars($fio); ?></h3>
    <p><?php echo htmlspecialchars($position); ?></p>
    <select multiple="multiple">
        <?php foreach ($options as $option): ?>
            <option value="<?php echo htmlspecialchars($option); ?>"><?php echo htmlspecialchars($option); ?></option>
        <?php endforeach; ?>
    </select>
</div>
