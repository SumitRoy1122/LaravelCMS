<?php
namespace App\Helpers;
use Request;
use DB;
/**
 *  
 */
class Menu
{
	static function defaultMenu($pushMenu = array())
	{
		$menuArr = array(
			'pages'	=>	array(
				'url'		=> 	url('/pages'),
				'label'		=>	'Pages',
				'submenu'	=>	array(
					array(
						'label'	=>	'Page List',
						'url'	=>		url('/pages')
					),
					array(
						'label'	=>	'Add A Page',
						'url'	=>	url('/pages/add-a-page')
					)
				)
			),
			'post'	=>	array(
				'url'		=> 	url('/posts'),
				'label'		=>	'Posts',
				'submenu'	=>	array(
					array(
						'label'	=>	'Posts',
						'url'	=>	url('/posts')
					),
					array(
						'label'	=>	'Add A Post',
						'url'	=>	url('/posts/add-a-post')
					)
				)
			),
			'form'	=>	array(
				'url'		=> 	url('/forms'),
				'label'		=>	'Forms',
				'submenu'	=>	array(
					array(
						'label'	=>	'Add A Form',
						'url'	=>	url('/forms/add-a-form')
					)
				)
			)
		);

		return $menus = is_array($pushMenu)?array_merge($menuArr,$pushMenu):$menuArr;
	}
}