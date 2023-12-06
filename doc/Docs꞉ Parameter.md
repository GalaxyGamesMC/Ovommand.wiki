[A - Getting started with Parameters](#a---getting-started-with-parameters)<br>
[B - Parameters & Overloads](#b---parameters--overloads)<br>
⠀⠀[1. Input types](#1-input-types)<br>
⠀⠀[2. List of Parameters](#2-list-of-parameters)<br>
⠀⠀[3. Overloads](#3-overloads)<br>
[C - Parameter priority [Important]](#c---parameter-priority)<br>
[D - How to add parameter to your commands](#d---how-to-add-parameter-to-your-commands)<br>
⠀⠀- [Meow](#)<br>
# A - Getting started with Parameters
In PocketMine-MP, CommandParameter represents a single parameter of the command overload; it accepts a certain type of input value.
It has a name and type that has auto-complete and displays client-side when the player enters commands.

With Ovommand, parameters are divided into separate classes that integrate support features and parse the received command results into data automatically.<br>
Eg: <!---For coloring purpose :)-->
```scala
/difficulty <difficulty: string> [test: bool]
/difficulty <difficulty: int>
```
where `/difficulty` is the command name with the slash, `difficulty` is the name of the parameter and (`int` or `string`) is the type of that parameter.

The above commands can be recreated using the following codes:
```php
class TestCMD extends BaseCommand{
	public function prepare() : void{
		$this->registerParameters(0,
			new EnumParameter("difficulty", ),
		);
		$this->registerParameters(1,
			new EnumParameter("difficulty", ),
		);
	}
}
//TODO: UPDATE LATER
//NOTE: FAILED EXAMPLE
```
# B - Parameters & Overloads:
## 1. Input types
| Type    | Description                                                                                                                                                                                                                                                                        | Supported |
|---------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|-----------|
| int     | A 32-bit `integer`, (1, 2, 3, -1, 21).                                                                                                                                                                                                                                             | true      |
| float   | Must be a floating point number. (1, 2.3, 4, 5.6)                                                                                                                                                                                                                                  | true      |
| x y z   | 3 floats separated by spaces to specify coordinates.<br>Each value can also have a tilde (~), which indicates no change from the execution origin on that axis, or a tilde followed by a number (~5) to indicate the number of blocks away from the execution origin on that axis. | true      |
| string  | Either a single word or text within "quotation marks".                                                                                                                                                                                                                             | true      |
| message | Text that does not need to be in quotation marks.                                                                                                                                                                                                                                  | true      |
| json    | JSON-formatted text.                                                                                                                                                                                                                                                               | false     |
| target  | Either a player name or a target selector.                                                                                                                                                                                                                                         | true      |
| enum    | Enum registered by EnumManager or Default Vanilla Enums.                                                                                                                                                                                                                           | true      |

**Note: `x y z` once have caret (`^`), the rest have to be caret otherwise a `BrokenSyntaxResult` would be returned!** <sub>table sucks with long descriptions</sub>

## 2. List of Parameters

| Name                   | Type    | Return                                               |
|------------------------|---------|------------------------------------------------------|
| IntParameter           | int     | `ValueResult` or `BrokenSyntaxResult` if failed      |
| FloatParameter         | float   | `ValueResult` or `BrokenSyntaxResult` if failed      |
| StringParameter        | string  | `ValueResult` or `BrokenSyntaxResult` if failed      |
| TextParameter          | message | `ValueResult` or `BrokenSyntaxResult` if failed      |
| EnumParameter          | enum    | `ValueResult` or `BrokenSyntaxResult` if failed      |
| BooleanParameter       | enum    | `ValueResult` or `BrokenSyntaxResult` if failed      |
| PositionParameter      | x y z   | `CoordinateResult` or `BrokenSyntaxResult` if failed |
| BlockPositionParameter | x y z   | `CoordinateResult` or `BrokenSyntaxResult` if failed |
| TargetParameter        | target  | `TargetResult` or `BrokenSyntaxResult` if failed     |
<!---
Table2

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Type</th>
            <th>Return</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>IntParameter</td>
            <td>int</td>
            <td rowspan=6><code>ValueResult</code> or <code>BrokenSyntaxResult</code> if failed</td>
        </tr>
        <tr>
            <td>FloatParameter</td>
            <td>float</td>
        </tr>
        <tr>
            <td>StringParameter</td>
            <td>string</td>
        </tr>
        <tr>
            <td>TextParameter</td>
            <td>message</td>
        </tr>
        <tr>
            <td>EnumParameter</td>
            <td rowspan=2>enum</td>
        </tr>
        <tr>
            <td>BooleanParameter</td>
        </tr>
        <tr>
            <td>PositionParameter</td>
            <td rowspan=2>x y z</td>
            <td rowspan=2><code>CoordinateResult</code> or <code>BrokenSyntaxResult</code> if failed</td>
        </tr>
        <tr>
            <td>BlockPositionParameter</td>
        </tr>
        <tr>
            <td>TargetParameter</td>
            <td>target</td>
            <td><code>TargetResult</code> or <code>BrokenSyntaxResult</code> if failed</td>
        </tr>
    </tbody>
</table>
-->

## 3. Overloads

# C - Parameter priority
Some parameters have higher priority than others with the auto-complete & hint. This is mostly a bug that mojang don't bother to fix. Have fun and suffer C:

you can make a bug report and hope for the best...

Eg: <br>
Target has higher priority than a lot of parameters <br>
String has higher priority than some <br>
Position has equal priority to String <br>

Soft enums will break the auto-hint!

In short, those parameters require data-type input such as int, string, etc... most likely to have higher priority than those which have hardcoded value<br>

TODO: Make a list for this issue

# D - How to add parameter to your commands
Read [Docs꞉ Getting Started with Ovommand](https://github.com/GalaxyGamesMC/Ovommand/wiki/Docs%EA%9E%89-Getting-Started-with-Ovommand) before continuing with these following steps.

<hr><p align="center">
<img alt="ovo_warning" src="https://raw.githubusercontent.com/idumpster/image/main/ovommand/svg/yellow/short/ovommand_stupon.svg" width="65" height="45"><br>
<sup>This wiki is under construction....</sup>
</p><hr>