# List of default command enums:
| Type                                          | Description                | Is vanilla | Supported |
|-----------------------------------------------|----------------------------|------------|-----------|
| [`Boolean`](#boolean)                         | Boolean value              | true       | true      |
| [`GameMode`](#gamemode)                       | Minecraft Vanilla Gamemode | true       | true      |
| [`PocketMine GameMode`](#pocketmine-gamemode) | PocketMine-MP Gamemode     | false      | true      |
| [`Online Players`](#pocketmine-gamemode)      | PocketMine-MP Gamemode     | false      | true      |

# Values
## Boolean
| Name    | Aliases | Value |
|---------|---------|-------|
| `true`  |         | true  |
| `false` |         | false |
## GameMode
| Name        | Aliases | Value                                                                                                                                      |
|-------------|---------|--------------------------------------------------------------------------------------------------------------------------------------------|
| `adventure` | `a`     | [`Gamemode::ADVENTURE()`](https://github.com/pmmp/PocketMine-MP/blob/c028bb9055c28aa9e64349fc42cd341d4a2e930c/src/player/GameMode.php#L37) |
| `creative`  | `c`     | [`Gamemode::CREATIVE()`](https://github.com/pmmp/PocketMine-MP/blob/c028bb9055c28aa9e64349fc42cd341d4a2e930c/src/player/GameMode.php#L38)  |
| `spectator` |         | [`Gamemode::SPECTATOR()`](https://github.com/pmmp/PocketMine-MP/blob/c028bb9055c28aa9e64349fc42cd341d4a2e930c/src/player/GameMode.php#L39) |
| `survival`  | `s`     | [`Gamemode::SURVIVAL()`](https://github.com/pmmp/PocketMine-MP/blob/c028bb9055c28aa9e64349fc42cd341d4a2e930c/src/player/GameMode.php#L40)  |
## PocketMine GameMode
| Name        | Show aliases | Hidden aliases | Value                                                                                                                                      |
|-------------|--------------|----------------|--------------------------------------------------------------------------------------------------------------------------------------------|
| `adventure` | `a`          | `2`            | [`Gamemode::ADVENTURE()`](https://github.com/pmmp/PocketMine-MP/blob/c028bb9055c28aa9e64349fc42cd341d4a2e930c/src/player/GameMode.php#L37) |
| `creative`  | `c`          | `1`            | [`Gamemode::CREATIVE()`](https://github.com/pmmp/PocketMine-MP/blob/c028bb9055c28aa9e64349fc42cd341d4a2e930c/src/player/GameMode.php#L38)  |
| `spectator` | `v`          | `3`            | [`Gamemode::SPECTATOR()`](https://github.com/pmmp/PocketMine-MP/blob/c028bb9055c28aa9e64349fc42cd341d4a2e930c/src/player/GameMode.php#L39) |
| `survival`  | `s`          | `0`            | [`Gamemode::SURVIVAL()`](https://github.com/pmmp/PocketMine-MP/blob/c028bb9055c28aa9e64349fc42cd341d4a2e930c/src/player/GameMode.php#L40)  |
## Online players
Show all online players
