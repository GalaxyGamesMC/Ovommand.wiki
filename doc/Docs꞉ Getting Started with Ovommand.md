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






# A - How to use Ovommand
If you have experience with Commando before, you can easily use this framework. The structure is kinda similar in a way, ~~cuz I copy it~~.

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

```php
use galaxygames\ovommand\BaseCommand;use galaxygames\ovommand\BaseSubCommand;
class TestCommand extends BaseCommand{
    public function setup() : void{
		$this->registerSubCommand(new TestSubCommand("sub1", "this"));
		$this->registerSubCommand(new TestSubCommand("sub2"));
	}
}

class TestSubCommand extends BaseSubCommand{}
```
you can register ~~infinite~~ sub commands to sub command itself too `C:`
```php

```

