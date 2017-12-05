<?php
/**
 * 基础模型特性
 * User: su
 * Date: 17-12-6
 * Time: 上午12:00
 */

namespace Finance\FinanceTraitModel;


trait Base
{

    /**
     * @return mixed
     */
    public function show()
    {
        // TODO: Implement show() method.
    }

    /**
     * @return mixed
     */
    public function index()
    {
        // TODO: Implement index() method.
    }

    /**
     * @param array $input
     * @return mixed
     */
    public function store(array $input): bool
    {
        // TODO: Implement store() method.
    }

    /**
     * @param array $input
     * @return mixed
     */
    public function update(array $input): bool
    {
        // TODO: Implement update() method.
    }

    /**
     * @param array $input
     * @return bool
     */
    public function destroy(array $input): bool
    {
        // TODO: Implement destroy() method.
    }

    /**
     * @return mixed
     */
    public function getKey()
    {
        return $this->key;
    }
}