<?php
$routes->get('/', 'Home::index');

$routes->get('/about', 'About::index');
$routes->get('/services', 'Services::index');
$routes->get('/projects', 'Projects::index');
$routes->get('/blog', 'Blog::index');
$routes->match(['get','post'],'/contact', 'Contact::index');
