NanoFormat
----------

The purpose of this format is to display a QrCode that a Nano (XNO) wallet can scan to pay the specified account. It
builds the `nano:` payment URI described in the
[Nano integration guide](https://docs.nano.org/integration-guides/the-basics/#uri-and-qr-code-standards).

Attributes of this class:

- **address**: Nano address (`nano_...`)
- **amount**: amount in raw, the smallest Nano unit (1 XNO = 10^30 raw). Pass it as a string, since whole XNO
  amounts are larger than a PHP integer
- **name**: label for that address (e.g. name of receiver)
- **message**: message that describes the transaction to the user

Every attribute except the address is optional and is left out of the URI when it is not set.

Usage
-----

```php

use Da\QrCode\QrCode;
use Da\QrCode\Format\NanoFormat;

$format = new NanoFormat([
    'address' => 'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3',
    'amount' => '1000000000000000000000000000000', // 1 XNO
    'name' => 'antonio',
]);

$qrCode = new QrCode($format);

header('Content-Type: ' . $qrCode->getContentType());

echo $qrCode->writeString();

```
