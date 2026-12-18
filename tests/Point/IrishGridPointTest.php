<?php

/**
 * PHPCoord.
 *
 * @author Doug Wright
 */
declare(strict_types=1);

namespace PHPCoord\Point;

use PHPCoord\Exception\InvalidCoordinateException;
use PHPCoord\UnitOfMeasure\Length\Metre;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class IrishGridPointTest extends TestCase
{
    public function testFromSixFigureRef(): void
    {
        $point = IrishGridPoint::fromGridReference('N000500');
        $expected = '(200000, 250000)';
        self::assertEquals($expected, $point);
    }

    public function testFromLowerCaseRef(): void
    {
        $point = IrishGridPoint::fromGridReference('w 675 718');
        $expected = '(167500, 71800)';
        self::assertEquals($expected, $point);
    }

    #[DataProvider('invalidGridReferences')]
    public function testFromInvalidRef(string $reference): void
    {
        $this->expectException(InvalidCoordinateException::class);
        IrishGridPoint::fromGridReference($reference);
    }

    public static function invalidGridReferences(): array
    {
        return [
            'letter I is not used' => ['I675718'],
            'not a letter' => ['16757189'],
            'letters in digits' => ['W67X718'],
        ];
    }

    public function testFromSixFigureRef2(): void
    {
        $point = IrishGridPoint::fromGridReference('W675718');
        $expected = '(167500, 71800)';
        self::assertEquals($expected, $point);
    }

    public function testFromSixFigureRef3(): void
    {
        $point = IrishGridPoint::fromGridReference('J321739');
        $expected = '(332100, 373900)';
        self::assertEquals($expected, $point);
    }

    public function testGridReferenceWhenComponentIsBelowOneHundredKilometres(): void
    {
        $point = new IrishGridPoint(new Metre(167500), new Metre(71800));
        self::assertEquals('W675718', $point->asGridReference(6));
        self::assertEquals('W 67500 71800', $point->asGridReferenceWithSpaces(10));

        $point = new IrishGridPoint(new Metre(4500), new Metre(80000));
        self::assertEquals('V045800', $point->asGridReference(6));
        self::assertEquals('V 045 800', $point->asGridReferenceWithSpaces(6));
    }

    public function testToSixFigureRef(): void
    {
        $point = new IrishGridPoint(new Metre(315904), new Metre(234671));
        $expected = 'O159346';
        self::assertEquals($expected, $point->asGridReference(6));
    }

    public function testToString(): void
    {
        $point = new IrishGridPoint(new Metre(315904), new Metre(234671));
        $expected = '(315904, 234671)';
        self::assertEquals($expected, $point);
    }
}
