<?php
/**
 * AM PRO Painting theme.
 *
 * inc/site-data.php  Business data, site map, FAQ and pending confirmations (BRIEF §1, §12)
 * inc/helpers.php    Template helpers (links, placeholders, icons)
 * inc/setup.php      Theme supports and assets (Tailwind, React, motion)
 * inc/schema.php     JSON-LD (BRIEF §10)
 * inc/pages.php      Site-map pages (auto-created), meta titles, breadcrumbs
 * inc/projects.php   "project" post type: fields, publish permission, queries (BRIEF §4.17)
 * inc/blog.php       Blog: /blog/{slug}/ URLs, the four draft articles, BlogPosting schema (BRIEF §5.10)
 * inc/redirects.php  301 redirects from the old Wix URLs (BRIEF §3)
 */

require_once get_theme_file_path('/inc/helpers.php');
require_once get_theme_file_path('/inc/site-data.php');
require_once get_theme_file_path('/inc/setup.php');
require_once get_theme_file_path('/inc/schema.php');
require_once get_theme_file_path('/inc/pages.php');
require_once get_theme_file_path('/inc/projects.php');
require_once get_theme_file_path('/inc/blog.php');
require_once get_theme_file_path('/inc/redirects.php');
