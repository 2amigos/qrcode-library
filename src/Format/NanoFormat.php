<?php

/*
 * This file is part of the 2amigos/qrcode-library project.
 *
 * (c) 2amigOS! <http://2am.tech/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Da\QrCode\Format;

/**
 * Class NanoFormat formats a string to properly create a Nano (XNO) payment URI
 *
 * @link https://docs.nano.org/integration-guides/the-basics/#uri-and-qr-code-standards
 * @package Da\QrCode\Format
 */
class NanoFormat extends AbstractFormat
{
    /**
     * @var string the name of the receiver.
     */
    public $name;
    /**
     * @var string the message that describes the transaction.
     */
    public $message;
    /**
     * @var string the Nano address (nano_...)
     */
    public $address;
    /**
     * @var string|int the payable amount in raw, the smallest Nano unit (1 XNO = 10^30 raw).
     *                 Pass it as a string: whole XNO amounts do not fit in a PHP integer.
     */
    public $amount;

    /**
     * @inheritdoc
     */
    public function getText(): string
    {
        $query = http_build_query(
            ['amount' => $this->amount, 'label' => $this->name, 'message' => $this->message],
            '',
            '&',
            PHP_QUERY_RFC3986
        );

        return $query === '' ? "nano:{$this->address}" : "nano:{$this->address}?{$query}";
    }
}
