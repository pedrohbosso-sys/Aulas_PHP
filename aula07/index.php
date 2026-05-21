<?php
$funcionario = [ 
    ["nome" => "Ana", "cargo" => "analista", ],
    ["nome" => "Carlos", "cargo" => "desenvolvedor", ],
    ["nome" => "Jõao", "cargo" => "gerente", ],
    ["nome" => "Mariana", "cargo" => "designer", ]

    
];

foreach ($funcionario as $f) {
    echo "Nome:" . $f["nome"] . "<br>";
    echo "Cargo:" . $f["cargo"] . "<br>";
    echo "Salário:" . $f["salario"] . "<br><br>";
}