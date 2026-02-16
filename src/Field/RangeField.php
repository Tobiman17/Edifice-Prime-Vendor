<?php

namespace NoirAtelier\EdificePrime\Field;

use SilverStripe\Forms\FormField;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\View\Requirements;

/**
 * Class RangeField
 *
 * A rangefield gives the user the option to select a value from a range, or set a range
 *
 * @todo    support for multiple handles, it seems not to work
 * @package NoirAtelier\EdificePrime\Field
 */
class RangeField extends FormField
{

	protected $start = [0];

	protected $min = 0;

	protected $max = 100;

	protected $range = [];

	protected $snap = false;

	protected $data = [];

	protected $density = 4;

	protected $showPips = true;

	protected $step;

	protected $unit = '';

	protected $decimalPlaces = 2;

	/**
	 * RangeField constructor.
	 *
	 * @param string $name       The internal field name, passed to forms.
	 * @param null|string $title The human-readable field label.
	 * @param int|array $start   Starting point(s) on the line
	 * @param mixed $value       The value of the field.
	 * @param int|array $min     Lowest value of the range
	 * @param int $max           Highest value of the range
	 * @param array $range       Associative array with keys which determine the percentage point on the range
	 *                           And values being the labels on the field
	 */
	public function __construct($name, $title = null, $start = 0, $min = 0, $max = 100, $range = [], $value = null)
	{
		if (!is_array($start)) {
			$start = [$start];
		}

		$this->start = $start;
		$this->min = $min;
		$this->max = $max;
		$this->range = $range;

		$this->setInputType('hidden');

		parent::__construct($name, $title, $value);
	}

	/**
	 * @param array $properties
	 *
	 * @return DBHTMLText
	 */
	public function field($properties = [])
	{
		Requirements::set_force_js_to_bottom(true);

		$this->setupData();

		/** @todo find a way to get this a bit nicer. It's the only way to get it in without breaking on submit */
		$properties['JSConfig'] = "var $this->name = " . json_encode($this->getData());
		$properties['VarName'] = $this->name;
		$properties['JSConfigOptionOnly'] = json_encode($this->getData());

		return parent::Field($properties);
	}

	/**
	 * @param string unit
	 * @param int $decimalPlaces
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setFormat($unit, $decimalPlaces): RangeField
	{
		$this->setUnit($unit);
		$this->setdecimalPlaces($decimalPlaces);

		return $this;
	}

	/**
	 *
	 */
	protected function setupData(): void
	{
		$data = [
			'start'             => $this->getStart(),
			'snap'              => $this->isSnap(),
			'animate'           => true,
			'animationDuration' => 300,
			'range'             => [
				'min' => $this->getMin(),
				'max' => $this->getMax(),
			],
			'unit'              => $this->getUnit(),
			'decimalPlaces'     => $this->getdecimalPlaces(),
		];

		if ($this->showPips) {
			// Show a scale with the slider
			$data['pips'] = [
				'mode'    => 'steps',
				'stepped' => true,
				'density' => $this->getDensity(),
			];
		}

		if ($this->getStep()) {
			$data['step'] = $this->getStep();
		}

		if (count($this->getRange())) { // Update the range if we've gotten a forced range
			$data['range'] = array_merge($data['range'], $this->getRange());
		}

		$this->setData($data);
	}

	/**
	 * @return array|int
	 */
	public function getStart()
	{
		return $this->start;
	}

	/**
	 * @param array|int $start
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setStart($start): RangeField
	{
		$this->start = (array)$start;

		return $this;
	}

	/**
	 * @return array
	 */
	public function getMin()
	{
		return $this->min;
	}

	/**
	 * @param int $min
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setMin($min): RangeField
	{
		$this->min = $min;

		return $this;
	}

	/**
	 * @return int
	 */
	public function getMax()
	{
		return $this->max;
	}

	/**
	 * @param int $max
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setMax($max): RangeField
	{
		$this->max = $max;

		return $this;
	}

	/**
	 * @return array
	 */
	public function getRange()
	{
		return $this->range;
	}

	/**
	 * @param array $range
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setRange($range): RangeField
	{
		$this->range = $range;

		return $this;
	}

	/**
	 * @return bool
	 */
	public function isSnap()
	{
		return $this->snap;
	}

	/**
	 * @param bool $snap
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setSnap($snap): RangeField
	{
		$this->snap = $snap;

		return $this;
	}

	/**
	 * @return array
	 */
	public function getData()
	{
		return $this->data;
	}

	/**
	 * @param array $data
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setData($data): RangeField
	{
		$this->data = $data;

		return $this;
	}

	/**
	 * @return int
	 */
	public function getDensity()
	{
		return $this->density;
	}

	/**
	 * @param int $density
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setDensity($density): RangeField
	{
		$this->density = $density;

		return $this;
	}

	/**
	 * @return bool
	 */
	public function isShowPips()
	{
		return $this->showPips;
	}

	/**
	 * @param bool $showPips
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setShowPips($showPips): RangeField
	{
		$this->showPips = $showPips;

		return $this;
	}

	/**
	 * @return bool|int
	 */
	public function getStep()
	{
		return $this->step;
	}

	/**
	 * @param bool|int $step
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setStep($step): RangeField
	{
		$this->step = $step;

		return $this;
	}

	/**
	 * @return string
	 */
	public function getUnit()
	{
		return $this->unit;
	}

	/**
	 * @param string $unit
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setUnit($unit): RangeField
	{
		$this->unit = $unit;

		return $this;
	}

	/**
	 * @return int
	 */
	public function getDecimalPlaces()
	{
		return $this->decimalPlaces;
	}

	/**
	 * @param int $decimalPlaces
	 *
	 * @return \NoirAtelier\EdificePrime\Field\RangeField
	 */
	public function setDecimalPlaces($decimalPlaces): RangeField
	{
		$this->decimalPlaces = $decimalPlaces;

		return $this;
	}
}
