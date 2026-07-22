<?php
$routes->get('/', 'Home::index');

$routes->get('/about', 'About::index');
$routes->get('/services', 'Services::index');
// Individual service pages (slug)
$routes->get('/services/(:segment)', 'Services::show/$1');
$routes->get('/projects', 'Projects::index');
$routes->get('/blog', 'Blog::index');
$routes->match(['get','post'],'/contact', 'Contact::index');
