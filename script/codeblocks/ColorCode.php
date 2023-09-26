<?php
declare(strict_types=1);

$text = "/difficulty <difficulty: string> [hi: meow]
/difficulty <difficulty: bool> [hi: int]
/difficulty <difficulty: string> hello";

$langs = [
	"ASP.NET" => "asp",
	"C" => "c",
	"C++" => "cpp",
	"C#" => "cs",
	"Clojure" => "clj",
	"CSS" => "css",
	"cURL" => "curl",
	"D" => "d",
	"Dart" => "dart",
	"Diff" => "diff",
	"Docker" => "dockerfile",
	"Erlang" => "erl",
	"Go" => "go",
	"GraphQL" => "gql",
	"Groovy" => "groovy",
	"Handlebars" => "hbs",
	"HTML" => "html",
	"XML" => "xml",
	"HTTP" => "http",
	"Java" => "java",
	"JavaScript" => "js",
	"JSX" => "jsx",
	"JSON" => "json",
	"Julia" => "jl",
	"Kotlin" => "kotlin",
	"Liquid" => "liquid",
	"Lua" => "lua",
	"Markdown" => "markdown",
	"Objective-C" => "objc",
	"Objective-C++" => "objc++",
	"OCaml" => "ml",
	"Perl" => "perl",
	"PHP" => "php",
	"PowerShell" => "ps1",
	"Python" => "python",
	"R" => "r",
	"React" => "jsx",
	"Ruby" => "ruby",
	"Rust" => "rust",
	"Scala" => "scala",
	"Shell" => "sh",
	"Solidity" => "sol",
	"SQL" => "sql",
	"Swift" => "swift",
	"TypeScript" => "ts",
	"YAML" => "yml"
];

$out = "";

foreach ($langs as $langName => $langCode) {
	$struct = $langName . "\n```" . $langCode . "\n". $text . "\n```\n\n";
	$out .= $struct;
}
file_put_contents("Test.md", $out);