<?php

/**
 * PHPCoord.
 *
 * @author Doug Wright
 */
declare(strict_types=1);

namespace PHPCoord\Point;

use DateTimeInterface;
use PHPCoord\CoordinateReferenceSystem\Projected;
use PHPCoord\Exception\InvalidCoordinateException;
use PHPCoord\UnitOfMeasure\Length\Length;
use PHPCoord\UnitOfMeasure\Length\Metre;

use function class_alias;
use function class_exists;
use function floor;
use function implode;
use function intdiv;
use function preg_match;
use function str_pad;
use function str_replace;
use function strlen;
use function strpos;
use function strtoupper;
use function substr;

use const STR_PAD_LEFT;

/**
 * N.B. This is the older 1975 system, not the current ITM system for which @see IrishTransverseMercatorPoint.
 */
class IrishGridPoint extends ProjectedPoint
{
    private const GRID_LETTERS = 'VWXYZQRSTULMNOPFGHJKABCDE';

    public function __construct(Length $easting, Length $northing, ?DateTimeInterface $epoch = null, ?Length $accuracy = null)
    {
        parent::__construct(Projected::fromSRID(Projected::EPSG_TM75_IRISH_GRID), $easting, $northing, null, null, $epoch, null, $accuracy);
    }

    /**
     * @param string $reference Irish grid reference (e.g. "T514131")
     */
    public static function fromGridReference(string $reference, ?DateTimeInterface $epoch = null, ?Length $accuracy = null): self
    {
        $reference = strtoupper(str_replace(' ', '', $reference));

        if (strlen($reference) % 2 === 0) {
            throw new InvalidCoordinateException('Grid ref must be an even number of characters');
        }

        if (preg_match('/^[A-HJ-Z]\d*$/D', $reference) !== 1) {
            throw new InvalidCoordinateException('Grid ref must be a grid letter followed by digits');
        }

        // Letter is 100km grid sq, origin at 0,0 of this square
        $minorEasting = strpos(self::GRID_LETTERS, $reference[0]) % 5 * 100000;
        $minorNorthing = floor(strpos(self::GRID_LETTERS, $reference[0]) / 5) * 100000;

        // numbers are a division of that square into smaller and smaller pieces
        $numericPortion = substr($reference, 1);
        $numericPortionSize = strlen($numericPortion) / 2;
        $gridSizeInMetres = 1 * (10 ** (5 - $numericPortionSize));

        $easting = $minorEasting + ((int) substr($numericPortion, 0, (int) $numericPortionSize) * $gridSizeInMetres);
        $northing = $minorNorthing + ((int) substr($numericPortion, -(int) $numericPortionSize, (int) $numericPortionSize) * $gridSizeInMetres);

        return new self(new Metre($easting), new Metre($northing), $epoch, $accuracy);
    }

    /**
     * Grid reference without spaces. e.g. T514131.
     */
    public function asGridReference(int $length): string
    {
        return implode('', $this->gridReference($length));
    }

    /**
     * Grid reference with spaces. e.g. T 514 131.
     */
    public function asGridReferenceWithSpaces(int $length): string
    {
        return implode(' ', $this->gridReference($length));
    }

    /**
     * Convert this grid reference into a grid reference string of a
     * given length (2, 4, 6, 8 or 10) including the character
     * designation for the 100km square. e.g. T514131.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    protected function gridReference(int $length): array
    {
        if ($length % 2 !== 0) {
            throw new InvalidCoordinateException('Chosen length must be an even number');
        }

        if ($length > 10) {
            throw new InvalidCoordinateException('Grid squares are 100,000m wide, max precision is 10');
        }

        $halfLength = intdiv($length, 2);

        $easting = (int) $this->easting->asMetres()->getValue();
        $northing = (int) $this->northing->asMetres()->getValue();

        // second (minor) letter is 100km grid sq, origin at 0,0 of this square
        $minorSquaresEast = intdiv($easting, 100000) % 5;
        $minorSquaresNorth = intdiv($northing, 100000) % 5;
        $minorLetterIndex = (5 * $minorSquaresNorth + $minorSquaresEast);
        $minorLetter = substr(self::GRID_LETTERS, $minorLetterIndex, 1);

        return [
            $minorLetter,
            substr(str_pad((string) ($easting % 100000), 5, '0', STR_PAD_LEFT), 0, $halfLength),
            substr(str_pad((string) ($northing % 100000), 5, '0', STR_PAD_LEFT), 0, $halfLength),
        ];
    }
}

if (!class_exists('PHPCoord\IrishGridPoint', false)) {
    class_alias(IrishGridPoint::class, 'PHPCoord\IrishGridPoint');
}
