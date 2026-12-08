<?php
/**
 * This file is part of FPDI
 *
 * @package   setasign\Fpdi
 * @copyright Copyright (c) 2018 Setasign - Jan Slabon (https://www.setasign.com)
 * @license   http://opensource.org/licenses/mit-license The MIT License
  */

namespace setasign\Fpdi\PdfParser\Type;

use setasign\Fpdi\PdfParser\PdfParserException;

/**
 * Exception for pdf type classes
 *
 * @package setasign\Fpdi\PdfParser\Type
 */
class PdfTypeException extends PdfParserException
{
    /**
     * @var integer
     */
    const NO_NEWLINE_AFTER_STREAM_KEYWORD = 0x0601;

    /**
     * @var integer
     */
    const INVALID_DATA_TYPE = 0x0602;

    /**
     * @var integer
     */
    const INVALID_DATA_SIZE = 0x0603;
}
