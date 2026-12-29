<?php

namespace Region\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Files\File;

class Region extends \Base\Controllers\BaseResourceController
{
	use ResponseTrait;
	protected $regionModel;

	function __construct()
	{
		$this->regionModel = new \Region\Models\RegionModel();
	}

	public function get_provinces()
	{
		$response = cache('region_provinces');
		if ($response === null) {
			$response = $this->regionModel
				->select('id,npp,code,name')
				->where('level', 1)
				->findAll();
			cache()->save('region_provinces', $response, 3600);
		}

		return $this->simpleResponse($response);
	}

	public function get_cities($code = '11')
	{
		$prefix   = rtrim((string) $code, '.') . '.';
		$cacheKey = 'region_cities_' . md5($prefix);
		$response = cache($cacheKey);
		if ($response === null) {
			$response = $this->regionModel
				->select('id,npp,code,name')
				->where('level', 2)
				->like('code', $prefix, 'after')
				->findAll();
			cache()->save($cacheKey, $response, 3600);
		}

		return $this->simpleResponse($response);
	}

	public function get_districts($code = '11.01')
	{
		$prefix   = rtrim((string) $code, '.') . '.';
		$cacheKey = 'region_districts_' . md5($prefix);
		$response = cache($cacheKey);
		if ($response === null) {
			$response = $this->regionModel
				->select('id,npp,code,name')
				->where('level', 3)
				->like('code', $prefix, 'after')
				->findAll();
			cache()->save($cacheKey, $response, 3600);
		}

		return $this->simpleResponse($response);
	}

	public function get_sub_districts($code = '11.01.01')
	{
		$prefix   = rtrim((string) $code, '.') . '.';
		$cacheKey = 'region_sub_districts_' . md5($prefix);
		$response = cache($cacheKey);
		if ($response === null) {
			$response = $this->regionModel
				->select('id,npp,code,name')
				->where('level', 4)
				->like('code', $prefix, 'after')
				->findAll();
			cache()->save($cacheKey, $response, 3600);
		}

		return $this->simpleResponse($response);
	}

	public function get_kab_kota()
	{
		$response = $this->regionModel
			->select('id,npp,code,name')
			->where('level', 2)
			->findAll();
		return $this->simpleResponse($response);
	}

	public function get_kelurahan($kab_kota_code = '73.73')
	{
		$response = $this->regionModel
			->select('id,npp,code,name')
			->where('level', 4)
			->like('code', $kab_kota_code)
			->findAll();
		return $this->simpleResponse($response);
	}

	// custom
	public function npp_provinces()
	{
		$response = $this->regionModel
			->select('npp as code,name')
			->where('level', 1)
			->findAll();
		return $this->simpleResponse($response);
	}

	public function npp_cities($npp = '11')
	{
		$response = $this->regionModel
			->select('npp as code,name')
			->where('level', 2)
			->where('npp', $npp)
			->findAll();
		return $this->simpleResponse($response);
	}

	public function npp_districts($npp = '1101')
	{
		$response = $this->regionModel
			->select('npp as code,name')
			->where('level', 3)
			->like('npp', $npp)
			->findAll();
		return $this->simpleResponse($response);
	}

	public function npp_sub_districts($npp = '110101')
	{
		$response = $this->regionModel
			->select('npp as code,name')
			->where('level', 4)
			->like('npp', $npp)
			->findAll();
		return $this->simpleResponse($response);
	}

	public function get_regions()
	{
		$response = $this->regionModel
			->select('npp,code,name')
			->where('level', 1)
			->findAll();
		return $this->simpleResponse($response);
	}
}
