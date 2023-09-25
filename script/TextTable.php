<?php
declare(strict_types=1);

/**
 * Creates a Markdown document based on the parsed documentation
 *
 * @author Peter-Christoph Haider <peter.haider@zeyon.net>
 * @package Apidoc
 * @version 1.00 (2014-04-04)
 * @license GNU Lesser Public License
 */
class TextTable{
	/** @var int The source path */
	public int $maxLen = 50;
	/** @var array The source path */
	private array $data = [];
	/** @var array The source path */
	private array $header = [];
	/** @var array The source path */
	private array $len = [];
	/** @var array The source path */
	private array $align = [
		'name' => 'L', 'type' => 'C'
	];

	/**
	 * @param array|null $header The header array [key => label, ...]
	 * @param array      $content Content
	 * @param array|null $align Alignment options [key => L|R|C, ...]
	 */
	public function __construct(array $header = null, array $content = array(), ?array $align = null){
		if ($header) {
			$this->header = $header;
		} elseif ($content) {
			foreach ($content[0] as $key => $value) {
				$this->header[$key] = $key;
			}
		}

		foreach ($this->header as $key => $label) {
			$this->len[$key] = mb_strlen($label);
		}

		if (is_array($align)) {
			$this->setAlign($align);
		}

		$this->addData($content);
	}

	/**
	 * Overwrite the alignment array
	 *
	 * @param array $align Alignment options [key => L|R|C, ...]
	 */
	public function setAlign(array $align) : void{
		$this->align = $align;
	}

	/**
	 * Add data to the table
	 *
	 * @param array $content Content
	 */
	public function addData(array $content) : self{
		foreach ($content as &$row) {
			foreach ($this->header as $key => $value) {
				if (!isset($row[$key])) {
					$row[$key] = '-';
				} elseif (mb_strlen($row[$key]) > $this->maxLen) {
					$this->len[$key] = $this->maxLen;
					$row[$key] = mb_substr($row[$key], 0, $this->maxLen - 3) . '...';
				} elseif (mb_strlen($row[$key]) > $this->len[$key]) {
					$this->len[$key] = mb_strlen($row[$key]);
				}
			}
		}
		unset($row);

		$this->data += $content;
		return $this;
	}

	/**
	 * Add a delimiter
	 *
	 * @return string
	 */
	private function renderDelimiter() : string{
		$res = '|';
		foreach ($this->len as $key => $l) {
			$res .=
				(isset($this->align[$key]) && ($this->align[$key] === 'C' || $this->align[$key] === 'L')
					? ':' : ' ') . str_repeat('-', $l) .
				(isset($this->align[$key]) && ($this->align[$key] === 'C' || $this->align[$key] === 'R')
					? ':' : ' ') . '|';
		}
		return $res . "\n";
	}

	/**
	 * Render a single row
	 *
	 * @param array $row
	 *
	 * @return string
	 */
	private function renderRow(array $row) : string{
		$res = '|';
		foreach ($this->len as $key => $l) {
			$res .= ' ' . $row[$key] . ($l > mb_strlen($row[$key]) ? str_repeat(' ', $l - mb_strlen($row[$key])) : '') . ' |';
		}

		return $res . "\r\n";
	}

	/**
	 * Render the table
	 *
	 * @param array $content Additional table content
	 *
	 * @return string
	 */
	public function render(array $content = array()) : string{
		$this->addData($content);

		$res = $this->renderRow($this->header) . $this->renderDelimiter();
		foreach ($this->data as $row) {
			$res .= $this->renderRow($row);
		}

		return $res;
	}
}