<?php 


abstract class BaseService
{
    protected function success($data)
    {
        return response()->json($data);
    }
}
