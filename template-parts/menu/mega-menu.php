<?php
/**
 * Flip180 Mega Menu Implementation
 * 
 * This file contains the custom walker class and supporting functions
 * to create a responsive mega menu for WordPress.
 */

// Custom Walker Class for Mega Menu
class FP_Mega_Menu_Walker extends Walker_Nav_Menu {
    private $current_parent_id = 0;
    private $childless_items = [];
    private $childless_column_started = false;
    private $current_parent_title = '';
    private $current_parent_url = '';
    
    /**
     * Starts the list before the elements are added.
     */
    public function start_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            // First level - mega menu container
            $output .= '<div class="fp-mega-menu-wrapper">';
            $output .= '<div class="fp-mega-menu-container">';
        } elseif ($depth === 1) {
            // Second level - submenu container
            $output .= '<div class="fp-submenu-wrapper">';
        } else {
            // Default submenu behavior
            $output .= '<div class="fp-submenu-list">';
        }
    }
    
    /**
     * Ends the list of after the elements are added.
     */
    public function end_lvl(&$output, $depth = 0, $args = null) {

        if ($depth === 0) {
    
            /* --- papildomas „childless“ stulpelis --------------------- */
            if ( ! empty($this->childless_items) ) {
                $output .= '<div class="fp-mega-menu-column fp-childless-column">';
                foreach ( $this->childless_items as $item ) {
                    $output .= '<h3 class="fp-mega-menu-title"><a href="' . esc_url($item['url']) . '">' .
                                esc_html($item['title']) . '</a></h3>';
                }
                $output .= '</div>';
                $this->childless_items = [];
            }
    
            $output .= '</div>';  //  </div class="fp-mega-menu-container">

            $output .= '<div class="fp-mega-menu-ghost"></div>';
    
            $button_text = 'View all';
            $button_url  = '/podv';
    
            if ( $this->current_parent_title ) {
                $parent_txt  = strtolower($this->current_parent_title);
                if (!preg_match('/(s|o)$/i', $parent_txt)) {
                    $parent_txt .= 's';
                }
                $button_text .= ' ' . $parent_txt;
                $button_url   = $this->current_parent_url ?: '/' . sanitize_title($this->current_parent_title);
            }
    
            $output .= '<div class="fp-mega-menu-footer">';
            $output .=   '<a href="' . esc_url($button_url) . '" class="fp-btn fp-btn-outline-2 fp-btn-icon">'
                       . esc_html($button_text)
                       . ' <svg xmlns="http://www.w3.org/2000/svg" width="28.319" height="11.872" viewBox="0 0 28.319 11.872"><path id="Path_11195" data-name="Path 11195" d="M21.952,20.572a.5.5,0,1,0-.656.754l5.014,4.358L.494,26A.5.5,0,0,0,.5,27H.506l25.987-.317-4.182,4.811a.5.5,0,0,0,.755.656l5.253-6.042Z" transform="translate(0 -20.449)" fill="#1a1818"/></svg></a>';
            $output .= '</div>';  //  </div class="fp-mega-menu-footer">
    
            $output .= '</div>';  //  </div class="fp-mega-menu-wrapper">
    
        } elseif ( $depth === 1 ) {
            $output .= '</div>'; // </div class="fp-submenu-wrapper">
        } else {
            $output .= '</div>'; // </div class="fp-submenu-list">
        }
    }
    
    
    /**
     * Start the element output.
     */
    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        
        // Handle different menu levels
        if ($depth === 0) {
            // Top level menu item
            $this->current_parent_id = $item->ID;
            $this->current_parent_title = $item->title;
            $this->current_parent_url = $item->url;
            
            $classes[] = 'fp-menu-item';
            if ($has_children) {
                $classes[] = 'fp-has-mega-menu';
            }
            
            $class_names = implode(' ', array_filter($classes));
            
            $output .= '<li class="' . esc_attr($class_names) . '">';
            
            // Add hover attribute if it's the Services menu
            $hover_attr = '';
            if ($item->title === 'Services') {
                $hover_attr = ' data-hover="hover"';
            }
            
            $output .= '<a href="' . esc_url($item->url) . '" class="fp-menu-link"' . $hover_attr . '>' . esc_html($item->title) . '</a>';
            
        } elseif ($depth === 1) {
            // Second level items
            // Only output columns for items with children, collect childless items for later
            if ($has_children) {
                $output .= '<div class="fp-mega-menu-column">';
                $output .= '<h3 class="fp-mega-menu-title"><a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a></h3>';
            } else {
                // Store childless items to process them at the end
                $this->childless_items[] = [
                    'title' => $item->title,
                    'url' => $item->url
                ];
            }
        } else {
            // Third level items
            $link_classes = ['fp-submenu-link'];
            
            // Add active class if needed
            if (in_array('current-menu-item', $classes)) {
                $link_classes[] = 'fp-active';
            }
            
            $output .= '<a href="' . esc_url($item->url) . '" class="' . implode(' ', $link_classes) . '">' . esc_html($item->title) . '</a>';
        }
    }
    
    /**
     * Ends the element output.
     */
    public function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '</li>';
        } elseif ($depth === 1) {
            // Only close column div for items with children
            $classes = empty($item->classes) ? array() : (array) $item->classes;
            $has_children = in_array('menu-item-has-children', $classes);
            
            if ($has_children) {
                $output .= '</div>'; // Close fp-mega-menu-column
            }
        }
        // No closing needed for third level items (just links)
    }
}