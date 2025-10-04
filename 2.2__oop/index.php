<?php declare(strict_types=1);

class IntException extends Exception {}
class FloatException extends Exception {}
class StringException extends Exception {}
class BoolException extends Exception {}
class ArrayException extends Exception {}
class NullException extends Exception {}

function calculate($var) {
    if (is_int($var)) {
        throw new IntException('Переменная типа int (число) <br />');
    } elseif (is_float($var)) {
        throw new FloatException('Переменная типа float (число) <br />');
    } elseif (is_string($var)) {
        throw new StringException('Переменная типа string (строка) <br />');
    } elseif (is_bool($var)) {
        throw new BoolException('Переменная типа bool (булево значение) <br />');
    } elseif (is_array($var)) {
        throw new ArrayException('Переменная типа array (массив) <br />');
    } elseif (is_null($var)) {
        throw new NullException('Переменная типа null (объект) <br />');
    } else {
        throw new Exception('Неизвестный тип переменной <br />');
    }
}

$testValues = [1, 1.1, 'test', true, [1, 2, 3], null];

foreach ($testValues as $value) {
    try {
        calculate($value);
    } catch (IntException $e) {
        echo $value . ' - ' . $e->getMessage() . PHP_EOL;
    } catch (FloatException $e) {
        echo $value . ' - ' . $e->getMessage() . PHP_EOL;
    } catch (StringException $e) {
        echo $value . ' - ' . $e->getMessage() . PHP_EOL;
    } catch (BoolException $e) {
        echo $value . ' - ' . $e->getMessage() . PHP_EOL;
    } catch (ArrayException $e) {
        echo '[';
        foreach ($value as $val) {
            if ($val === end($value)) {echo $val;}
            else {echo $val . ', ';}            
        }
        echo '] - ' . $e->getMessage() . PHP_EOL;
    } catch (NullException $e) {
        echo $value . '-' . $e->getMessage() . PHP_EOL;
    } catch (Exception $e) {
        echo $value . '-' . 'Другое исключение: ' . $e->getMessage() . PHP_EOL;
    }
}