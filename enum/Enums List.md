# List of command enums:
| Type                                          | Description                | Is vanilla | Supported |
|-----------------------------------------------|----------------------------|------------|-----------|
| [`Boolean`](#boolean)                         | Boolean value              | true       | true      |
| [`GameMode`](#gamemode)                       | Minecraft Vanilla Gamemode | true       | true      |
| [`PocketMine GameMode`](#pocketmine-gamemode) | PocketMine-MP Gamemode     | false      | true      |
| [`Online Players`](#pocketmine-gamemode)      | PocketMine-MP Gamemode     | false      | true      |
## Boolean
Name: `Boolean`<br>
Supported: Yes<br>
Ovommand: [DefaultEnums::BOOLEAN](https://github.com/GalaxyGamesMC/Ovommand/blob/main/src/galaxygames/ovommand/enum/DefaultEnums.php)<br>
Source: [Microsoft Creator](https://learn.microsoft.com/en-us/minecraft/creator/commands/enums/boolean)

| Name    | Aliases | Value |
|---------|---------|-------|
| `true`  |         | true  |
| `false` |         | false |
## GameMode
Name: `GameMode`<br>
Supported: Yes<br>
Ovommand: [DefaultEnums::VANILLA_GAMEMODE](https://github.com/GalaxyGamesMC/Ovommand/blob/main/src/galaxygames/ovommand/enum/DefaultEnums.php)

| Name        | Aliases | Value                                                                                                  |
|-------------|---------|--------------------------------------------------------------------------------------------------------|
| `adventure` | `a`     | [`Gamemode::ADVENTURE()`](https://github.com/pmmp/PocketMine-MP/blob/main/src/player/GameMode.php#L37) |
| `creative`  | `c`     | [`Gamemode::CREATIVE()`](https://github.com/pmmp/PocketMine-MP/blob/main/src/player/GameMode.php#L38)  |
| `spectator` |         | [`Gamemode::SPECTATOR()`](https://github.com/pmmp/PocketMine-MP/blob/main/src/player/GameMode.php#L39) |
| `survival`  | `s`     | [`Gamemode::SURVIVAL()`](https://github.com/pmmp/PocketMine-MP/blob/main/src/player/GameMode.php#L40)  |
## PocketMine GameMode
Name: `PMGameMode`<br>
Supported: Yes<br>
Ovommand: [DefaultEnums::GAMEMODE](https://github.com/GalaxyGamesMC/Ovommand/blob/main/src/galaxygames/ovommand/enum/DefaultEnums.php)

| Name        | Show aliases | Hidden aliases | Value                                                                                                  |
|-------------|--------------|----------------|--------------------------------------------------------------------------------------------------------|
| `adventure` | `a`          | `2`            | [`Gamemode::ADVENTURE()`](https://github.com/pmmp/PocketMine-MP/blob/main/src/player/GameMode.php#L37) |
| `creative`  | `c`          | `1`            | [`Gamemode::CREATIVE()`](https://github.com/pmmp/PocketMine-MP/blob/main/src/player/GameMode.php#L38)  |
| `spectator` | `v`          | `3`            | [`Gamemode::SPECTATOR()`](https://github.com/pmmp/PocketMine-MP/blob/main/src/player/GameMode.php#L39) |
| `survival`  | `s`          | `0`            | [`Gamemode::SURVIVAL()`](https://github.com/pmmp/PocketMine-MP/blob/main/src/player/GameMode.php#L40)  |
## Online players
Name: `OnlinePlayers`<br>
Supported: Yes<br>
Ovommand: [DefaultEnums::ONLINE_PLAYER](https://github.com/GalaxyGamesMC/Ovommand/blob/main/src/galaxygames/ovommand/enum/DefaultEnums.php)

Show all online players
## 
