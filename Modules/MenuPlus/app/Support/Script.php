<?php

namespace Modules\MenuPlus\Support;

class Script
{
    public static function attachMenu($name, $style = null)
    {
        return "
            <?php \$menu = \Modules\MenuPlus\Facades\Menus::get('{$name}'); ?>
            <?php \$style = '$style'; ?>
        
            <?php if (\$menu): ?>
                <?php echo \"<div class=\\\"{\$style}\\\">\"; ?>
                <?php \Modules\MenuPlus\Support\Script::renderItems(\$menu->elements); ?>
                <?php echo \"</div>\"; ?>
            <?php endif; ?>
        ";
    }

    public static function renderItems($items)
    {
        echo "<ul class=\"mp-menu\">";
        foreach ($items as $element) {
            $metadata = dereference($element->metadata);
            
            $label = e($element->label);
            $link = e($element->link);
            $id = isset($metadata?->id) ? "id=\"".e($metadata->id).'"' : '';
            $class = isset($metadata->class) ? "class=\"".e($metadata->class).'"' : '';

            if (isset($element->metadata['icon'])) {
                $icon = dereference($element->metadata['icon']);
            }

            $iconPrefix = e(isset($icon) ? $icon->prefix : '');
            $iconName = e(isset($icon) ? $icon->iconName : '');
            $linkClass = count($element->items) == 0 ? 'link' : '';

            echo "<li class=\"mp-menu-element {$linkClass}\">";
            echo "<a href=\"{$link}\" {$id} {$class}>";
            echo "<i class=\"mp-menu-element-icon {$iconPrefix} fa-{$iconName}\"></i>";
            echo "<span class=\"mp-menu-element-label\">{$label}</span>";
            echo "</a>";
            if (count($element->items) > 0) {
                static::renderItems($element->items);
            }
            echo "</li>";
        }
        echo "</ul>";
    }
}
