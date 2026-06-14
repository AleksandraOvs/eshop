<?php
class Custom_Walker_Nav_Menu extends Walker_Nav_Menu
{

    // Начало уровня (подменю)
    function start_lvl(&$output, $depth = 0, $args = array())
    {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
    }

    // Конец уровня (подменю)
    function end_lvl(&$output, $depth = 0, $args = array())
    {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }

    // Начало элемента
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
    {
        if (is_array($args)) {
            $args = (object) $args;
        }

        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $class_names = join(' ', array_filter($classes));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= $indent . '<li' . $class_names . '>';

        $attributes  = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target)     ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn)        ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url)        ? ' href="' . esc_attr($item->url) . '"' : '';

        $title = apply_filters('the_title', $item->title, $item->ID);

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . $title . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

class Categories_Walker extends Walker_Nav_Menu
{
    private $parents = [];

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $svg_icon = '<svg width="8" height="14" viewBox="0 0 8 14" fill="none">
<path d="M0.75 0.75L6.58 6.58L0.75 12.41" stroke="white" stroke-opacity="0.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>';

        $classes = empty($item->classes) ? [] : (array) $item->classes;
        $class_names = implode(' ', array_filter($classes));
        $has_children = in_array('menu-item-has-children', $classes);

        $this->parents[$depth] = $item;

        // 👉 1 уровень (БЕЗ SVG)
        if ($depth === 0) {
            $output .= '<li class="' . esc_attr($class_names) . '">';

            $output .= '<a href="' . esc_url($item->url) . '">';
            $output .= esc_html($item->title);
            $output .= '</a>';

            if ($has_children) {
                $output .= '<div class="menu-categories__wrapper">';
                $output .= '<div class="container">';
            }
        }

        // 👉 2+ уровень
        else {
            $output .= '<div class="menu-item level-' . $depth . '">';

            $output .= '<a href="' . esc_url($item->url) . '">';
            $output .= esc_html($item->title);

            // 🔥 SVG ТОЛЬКО для 2 уровня (level-1)
            if ($depth === 1 && $has_children) {
                $output .= $svg_icon;
            }

            $output .= '</a>';
        }
    }

    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $parent = $this->parents[$depth] ?? null;

        // 👉 первый dropdown
        if ($depth === 0) {
            $output .= '<div class="menu-block">';

            if ($parent) {
                $output .= ' <div class="back">
        <svg width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13.6074 5.75L1.10742 5.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M5.75 0.75L0.75 5.75L5.75 10.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg></div>';
                $output .= '<h3 class="menu-title">';

                $output .= '<a href="' . esc_url($parent->url) . '">';
                $output .= esc_html($parent->title);
                $output .= '</a>';
                $output .= '</h3>';
            }

            $output .= '<div class="menu-items">';
        }

        // 👉 вложенные уровни
        else {
            $output .= '<div class="sub-menu-block">';

            if ($parent) {
                $output .= '<div class="back"><svg width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13.6074 5.75L1.10742 5.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5.75 0.75L0.75 5.75L5.75 10.75" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg></div>';
                $output .= '<h4 class="submenu-title">';
                $output .= '<a href="' . esc_url($parent->url) . '">';
                $output .= esc_html($parent->title);
                $output .= '</a>';
                $output .= '</h4>';
            }

            $output .= '<div class="sub-menu-items">';
        }
    }

    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        if ($depth === 0) {
            $output .= '</div>'; // menu-items
            $output .= '</div>'; // menu-block

            // extra
            $output .= '<div class="dropdown-extra">';
            $output .= '<p>Контент справа</p>';
            $output .= '</div>';
            $output .= '</div>'; // container 
            $output .= '</div>'; // wrapper
        } else {
            $output .= '</div>'; // sub-menu-items
            $output .= '</div>'; // sub-menu-block
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
        if ($depth === 0) {
            $output .= '</li>';
        } else {
            $output .= '</div>';
        }
    }
}
