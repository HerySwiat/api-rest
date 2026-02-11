<?php

namespace App\Filters;

use Illuminate\Http\Request;

class ApiFilter
{
    // parametros con los que se filtraran los modelos
    protected $safeParams = [];
    // mapear columnas a como queremos que se filtren
    protected $columnMap = [];
    // mapear operadores =, !=, >, <, >=, <=
    protected $operatorMap = [];

    public function transform(Request $request)
    {
        $eloQuery = [];
        foreach ($this->safeParams as $parm => $operators) {
            $query = $request->query($parm);
            if (!isset($query)) {
                continue;
            }
            $column = $this->columnMap[$parm] ?? $parm;
            foreach ($operators as $operator) {
                if (isset($query[$operator])) {
                    $eloQuery[] = [$column, $this->operatorMap[$operator], $query[$operator]];
                }
            }
        }
        return $eloQuery;
    }
}
