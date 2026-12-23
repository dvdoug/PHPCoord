<?php

/**
 * PHPCoord.
 *
 * @author Doug Wright
 */
declare(strict_types=1);

namespace PHPCoord\CoordinateOperation;

use function assert;
use function count;
use function min;

trait BicubicInterpolation
{
    protected float $startX;
    protected float $endX;
    protected float $startY;
    protected float $endY;
    protected int $numberOfColumns;
    protected int $numberOfRows;
    protected float $columnGridInterval;
    protected float $rowGridInterval;

    /**
     * @return float[]
     */
    public function interpolate(
        float $x,
        float $y
    ): array {
        $corners = $this->getCorners($x, $y);

        // p = 1 at the node that opens the cell. The unclamped fraction keeps
        // a point on the east or north edge on that cell's polynomial.
        $fractionX = ($x - $this->startX) / $this->columnGridInterval;
        $fractionY = ($y - $this->startY) / $this->rowGridInterval;
        $dx = 1 + $fractionX - (int) $fractionX;
        $dy = 1 + $fractionY - (int) $fractionY;

        $interpolations = [];
        for ($i = 0, $count = count($corners['lowerLeft']->getValues()); $i < $count; ++$i) {
            // Interpolate value at lower row
            $y0 = $this->interpolateCubic(
                $dx,
                $corners['lowerLeft']->getValues()[$i],
                $corners['lowerCentreLeft']->getValues()[$i],
                $corners['lowerCentreRight']->getValues()[$i],
                $corners['lowerRight']->getValues()[$i]
            );
            // Interpolate value at lower middle row
            $y1 = $this->interpolateCubic(
                $dx,
                $corners['middleLowerLeft']->getValues()[$i],
                $corners['middleLowerCentreLeft']->getValues()[$i],
                $corners['middleLowerCentreRight']->getValues()[$i],
                $corners['middleLowerRight']->getValues()[$i]
            );
            // Interpolate value at upper middle row
            $y2 = $this->interpolateCubic(
                $dx,
                $corners['middleUpperLeft']->getValues()[$i],
                $corners['middleUpperCentreLeft']->getValues()[$i],
                $corners['middleUpperCentreRight']->getValues()[$i],
                $corners['middleUpperRight']->getValues()[$i]
            );
            // Interpolate value at upper row
            $y3 = $this->interpolateCubic(
                $dx,
                $corners['upperLeft']->getValues()[$i],
                $corners['upperCentreLeft']->getValues()[$i],
                $corners['upperCentreRight']->getValues()[$i],
                $corners['upperRight']->getValues()[$i]
            );

            // Interpolate between rows
            $xy = $this->interpolateCubic($dy, $y0, $y1, $y2, $y3);
            $interpolations[] = $xy;
        }

        return $interpolations;
    }

    /**
     * Cubic interpolation at point p, where p is between 0 and 3.
     * Newton-Gregory forward polynomial.
     */
    private function interpolateCubic(float $p, float $valueAt0, float $valueAt1, float $valueAt2, float $valueAt3): float
    {
        assert($p >= 0 && $p <= 3);

        $difference1 = $valueAt1 - $valueAt0;
        $difference2 = $valueAt2 - $valueAt1;
        $difference3 = $valueAt3 - $valueAt2;
        $differenceDifferences1 = $difference2 - $difference1;
        $differenceDifferences2 = $difference3 - $difference2;
        $differenceDifferenceDifferences = $differenceDifferences2 - $differenceDifferences1;

        return $valueAt0 + $p * $difference1 + $p / 2 * ($p - 1) * $differenceDifferences1 + $p * ($p - 1) * ($p - 2) / 6 * $differenceDifferenceDifferences;
    }

    /**
     * @return GridValues[]
     */
    private function getCorners(float $x, float $y): array
    {
        // Method:
        // Fit a 4x4 window over the point. The point lies between the
        // second and third sample. A sample past the grid is 0. Column 0
        // is never read. When the window starts on row or column 0, that
        // real edge is replaced by linear extrapolation.
        //
        // The column and row are clamped to count-2 before stepping back
        // one, so the window never starts on the north or east edge.

        // Find which column should be LEAST when fitting
        // a 4x4 window around the point.
        $fractionX = ($x - $this->startX) / $this->columnGridInterval;
        $xIndex = min((int) $fractionX, $this->numberOfColumns - 2) - 1;

        // Find which row should be LEAST when fitting
        // a 4x4 window around the point.
        $fractionY = ($y - $this->startY) / $this->rowGridInterval;
        $yIndex = min((int) $fractionY, $this->numberOfRows - 2) - 1;

        $lowerLeft = $this->sample($xIndex, $yIndex);
        $lowerCentreLeft = $this->sample($xIndex + 1, $yIndex);
        $lowerCentreRight = $this->sample($xIndex + 2, $yIndex);
        $lowerRight = $this->sample($xIndex + 3, $yIndex);
        $middleLowerLeft = $this->sample($xIndex, $yIndex + 1);
        $middleLowerCentreLeft = $this->sample($xIndex + 1, $yIndex + 1);
        $middleLowerCentreRight = $this->sample($xIndex + 2, $yIndex + 1);
        $middleLowerRight = $this->sample($xIndex + 3, $yIndex + 1);
        $middleUpperLeft = $this->sample($xIndex, $yIndex + 2);
        $middleUpperCentreLeft = $this->sample($xIndex + 1, $yIndex + 2);
        $middleUpperCentreRight = $this->sample($xIndex + 2, $yIndex + 2);
        $middleUpperRight = $this->sample($xIndex + 3, $yIndex + 2);
        $upperLeft = $this->sample($xIndex, $yIndex + 3);
        $upperCentreLeft = $this->sample($xIndex + 1, $yIndex + 3);
        $upperCentreRight = $this->sample($xIndex + 2, $yIndex + 3);
        $upperRight = $this->sample($xIndex + 3, $yIndex + 3);

        if ($yIndex === 0) {
            $lowerLeft = 2 * $middleLowerLeft - $middleUpperLeft;
            $lowerCentreLeft = 2 * $middleLowerCentreLeft - $middleUpperCentreLeft;
            $lowerCentreRight = 2 * $middleLowerCentreRight - $middleUpperCentreRight;
            $lowerRight = 2 * $middleLowerRight - $middleUpperRight;
        }
        if ($xIndex === 0) {
            $lowerLeft = 2 * $lowerCentreLeft - $lowerCentreRight;
            $middleLowerLeft = 2 * $middleLowerCentreLeft - $middleLowerCentreRight;
            $middleUpperLeft = 2 * $middleUpperCentreLeft - $middleUpperCentreRight;
            $upperLeft = 2 * $upperCentreLeft - $upperCentreRight;
        }
        if ($yIndex === 0 && $xIndex === 0) {
            $lowerLeft = 4 * $middleLowerCentreLeft - 2 * $middleLowerCentreRight - 2 * $middleUpperCentreLeft + $middleUpperCentreRight;
        }

        return [
            'lowerLeft' => $this->corner($xIndex, $yIndex, $lowerLeft),
            'lowerCentreLeft' => $this->corner($xIndex + 1, $yIndex, $lowerCentreLeft),
            'lowerCentreRight' => $this->corner($xIndex + 2, $yIndex, $lowerCentreRight),
            'lowerRight' => $this->corner($xIndex + 3, $yIndex, $lowerRight),
            'middleLowerLeft' => $this->corner($xIndex, $yIndex + 1, $middleLowerLeft),
            'middleLowerCentreLeft' => $this->corner($xIndex + 1, $yIndex + 1, $middleLowerCentreLeft),
            'middleLowerCentreRight' => $this->corner($xIndex + 2, $yIndex + 1, $middleLowerCentreRight),
            'middleLowerRight' => $this->corner($xIndex + 3, $yIndex + 1, $middleLowerRight),
            'middleUpperLeft' => $this->corner($xIndex, $yIndex + 2, $middleUpperLeft),
            'middleUpperCentreLeft' => $this->corner($xIndex + 1, $yIndex + 2, $middleUpperCentreLeft),
            'middleUpperCentreRight' => $this->corner($xIndex + 2, $yIndex + 2, $middleUpperCentreRight),
            'middleUpperRight' => $this->corner($xIndex + 3, $yIndex + 2, $middleUpperRight),
            'upperLeft' => $this->corner($xIndex, $yIndex + 3, $upperLeft),
            'upperCentreLeft' => $this->corner($xIndex + 1, $yIndex + 3, $upperCentreLeft),
            'upperCentreRight' => $this->corner($xIndex + 2, $yIndex + 3, $upperCentreRight),
            'upperRight' => $this->corner($xIndex + 3, $yIndex + 3, $upperRight),
        ];
    }

    private function sample(int $column, int $row): float
    {
        // A column is stored only when the index one place west is on the grid, so column 0 is never used.
        if ($column < 1 || $row < 0 || $column >= $this->numberOfColumns || $row >= $this->numberOfRows) {
            return 0.0;
        }

        return $this->getRecord($column, $row)->getValues()[0];
    }

    private function corner(int $column, int $row, float $value): GridValues
    {
        return new GridValues(
            $column * $this->columnGridInterval + $this->startX,
            $row * $this->rowGridInterval + $this->startY,
            [$value]
        );
    }
}
