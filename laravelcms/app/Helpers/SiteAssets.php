<?php
namespace App\Helpers;
use Request;
use DB;
/**
 *  
 */
class SiteAssets
{
	static function getform($arr = array())
	{
		$query = DB::table('forms');
		if(!empty($arr['select']))
		{
			$query->select($arr['select']);
		}
		if(!empty($arr['where']))
		{
			$query->where($arr['where']);
		}
		if(!empty($arr['wherein']))
		{
			$query->whereIn($arr['wherein']);
		}
		if(!empty($arr['orderby']))
		{
			$query->orderBy($arr['orderby']);
		}
		if(!empty($arr['groupby']))
		{
			$query->groupBy($arr['groupby']);
		}
		$form = $query->get();
		return $form;
	}

	static function getlayout($arr = array())
	{
		$query = DB::table('layout');
		if(!empty($arr['select']))
		{
			$query->select($arr['select']);
		}
		if(!empty($arr['where']))
		{
			$query->where($arr['where']);
		}
		if(!empty($arr['wherein']))
		{
			$query->whereIn($arr['wherein']);
		}
		if(!empty($arr['orderby']))
		{
			$query->orderBy($arr['orderby']);
		}
		if(!empty($arr['groupby']))
		{
			$query->groupBy($arr['groupby']);
		}
		$layout = $query->get();
		return $layout;
	}
}