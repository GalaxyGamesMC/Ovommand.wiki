<details><summary>⠀</summary>

MEOW
====

# A - Understand Overloads

CommandOverload represents an overload of a command. This overload can be compared to function overloading
// in languages such as java. It represents a single usage of the command. A command may have multiple
// different overloads, which are handled differently.
type CommandOverload struct {
// Chaining determines if the parameters use chained subcommands or not.
Chaining bool
// Parameters is a list of command parameters that are part of the overload. These parameters specify the
// usage of the command when this overload is applied.
Parameters []CommandParameter
}
</details>

[A - How to use Ovommand](#a---how-to-use-ovommand)<br>
⠀⠀[1. Hook Ovommand to your plugin](#1-hook-ovommand-to-your-plugin)<br>
⠀⠀[2. Create command/subCommand class](#2-create-commandsubcommand-class)<br>
⠀⠀[3. Register command to server](#3-register-command-to-server)<br>
[B - Links](#b---links)
# A - How to use Ovommand
If you have experience with Commando before, you can easily use this framework. The structure is kinda similar in a way.

## 1. Hook Ovommand to your plugin
```php
use pocketmine\plugin\PluginBase;

class TestPlugin extends PluginBase{
    protected function onEnable() : void{
        OvommandHook::register($this);
    }
}
```
MSG MSG
## 2. Create command/subCommand class
Source: <br>
[BaseCommand](https://github.com/GalaxyGamesMC/Ovommand/blob/main/src/galaxygames/ovommand/BaseCommand.php#L16)<br>
[BaseSubCommand](https://github.com/GalaxyGamesMC/Ovommand/blob/main/src/galaxygames/ovommand/BaseSubCommand.php#L22)

```php
use galaxygames\ovommand\BaseCommand;
use galaxygames\ovommand\BaseSubCommand;

class TestCommand extends BaseCommand{
    public function setup() : void{
        $this->registerSubCommand(new TestSubCommand("sub1", ));
        $this->registerSubCommand(new TestSubCommand("sub2"));
    }

    public function onRun(CommandSender $sender, string $label, array $args, string $preLabel = "") : void{}
}

class TestSubCommand extends BaseSubCommand{
    public function setup() : void{}

    public function onRun(CommandSender $sender, string $label, array $args, string $preLabel = "") : void{}
}
```
you can register ~~infinite~~ sub commands to sub command itself too `C:`

```php
class TestSubCommand extends BaseSubCommand{
    public function setup() : void{
        $this->registerSubCommand(new TestSubCommand("subSub"));
    }
    
    public function onRun(CommandSender $sender, string $label, array $args, string $preLabel = "") : void{}
}

class TestSubSubCommand extends BaseSubCommand{
    protected function setup() {}
    
    public function onRun(CommandSender $sender, string $label, array $args, string $preLabel = "") : void{}
}
```
## 3. Register command to server
```php
use pocketmine\plugin\PluginBase;

class TestPlugin extends PluginBase{
    protected function onEnable() : void{
        OvommandHook::register($this);
        $this->getServer()->getCommandMap()->register("ovo", new TestCommand($this, "test", "Test ovo command", aliases: ["t", "ovo"]));
    }
}
```

# B - Links
<p align="center">
<a href="https://github.com/idumpster/OvoTest">Demo plugin</a><br>
<a href="https://github.com/GalaxyGamesMC/Ovommand/wiki/Docs%EA%9E%89-Parameter">Doc: Parameter</a>⠀
<a href="https://github.com/GalaxyGamesMC/Ovommand/wiki/Docs%EA%9E%89-Enum">Doc: Enum</a>⠀
<a href="https://github.com/GalaxyGamesMC/Ovommand/wiki/Docs%EA%9E%89-Result">Doc: Result</a>⠀⠀⠀
</p>

<hr><div align="center">
<img alt="ovo_warning" src="https://raw.githubusercontent.com/idumpster/image/main/ovommand/svg/yellow/short/ovommand_stupon.svg" width="65" height="45"><br>
<sub>This wiki is under construction....</sub>
</div><hr>