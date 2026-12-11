<?php declare(strict_types=1);

namespace JuanchoSL\DataTransfer\Repositories;

use JuanchoSL\Exceptions\UnprocessableEntityException;
use JuanchoSL\Validators\Types\Strings\StringValidation;

class CsvDataTransfer extends ArrayDataTransfer
{
    protected string $separator = ',';

    /**
     * Summary of __construct
     * @param array<int|string>|string $csv
     * @throws UnprocessableEntityException
     */
    public function __construct(array|string $csv)
    {
        if (is_string($csv)) {
            if (!StringValidation::isBinary($csv) && is_file($csv) && file_exists($csv)) {
                $csv = file($csv);
            } else {
                $csv = str_replace(["\r\n", "\n"], "\r", $csv);
                $csv = explode("\r", $csv);
            }
        }
        if (!is_iterable($csv) or empty($csv)) {
            throw new UnprocessableEntityException("No contents has been received");
        }
        if (($current = current($csv)) === false) {
            throw new UnprocessableEntityException("No headers has been readed");
        }
        $result = [];
        if (count($csv) > 1) {
            $headers = array_filter(str_getcsv((string) $current, $this->separator, "\"", "\\"));
            $headers_num = count($headers);
            $csv = array_slice($csv, 1);
            foreach ($csv as $line) {
                $body = str_getcsv((string) $line, $this->separator, "\"", "\\");
                if (count($body) < $headers_num) {
                    break;
                }
                $result[] = array_combine($headers, array_slice($body, 0, $headers_num));
            }
        }
        parent::__construct($result);
    }

}