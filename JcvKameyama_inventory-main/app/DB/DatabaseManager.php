<?php

namespace App\DB;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Schema;

class DatabaseManager
{
    /**
     * データの保存（登録/更新）を行う
     *
     * @param array $params [
     *     'table' => string テーブル名,
     *     'data' => array|array[] 登録・更新データ（単一または配列）,
     *     'conditions' => array 更新時の条件 (optional),
     *     'userId' => string ユーザーID
     * ]
     * @return bool
     */
    public static function save(array $params): bool
    {
        $result = self::executeSave($params);
        if ($result) {
            self::clearCache($params['table']);
        }
        return $result;
    }

    /**
     * トランザクション内での実行
     *
     * @param callable $callback
     * @return mixed
     */
    public static function transaction(callable $callback)
    {
        try {
            return DB::transaction($callback);
        } catch (\Exception $e) {
            \Log::error('DatabaseManager transaction error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * データの取得
     *
     * @param array $params [
     *     'table' => string テーブル名,
     *     'joins' => array 結合定義 (optional),
     *     'conditions' => array 検索条件 (optional),
     *     'select' => array 取得カラム (optional),
     *     'orderBy' => array ソート条件 (optional),
     *     'groupBy' => array グループ化 (optional),
     *     'first' => bool 単一レコード取得フラグ (optional)
     * ]
     * @return mixed
     */
    public static function find(array $params)
    {
        $useCache = $params['cache'] ?? false;
        unset($params['cache']);

        if (!$useCache) {
            return self::executeFind($params);
        }

        $cacheKey = self::generateCacheKey('find', $params);
        $cacheMinutes = is_numeric($useCache) ? (int)$useCache : 60;

        self::saveCacheKey($params['table'], $cacheKey);

        return self::remember($cacheKey, $cacheMinutes, function () use ($params) {
            return self::executeFind($params);
        });
    }

    /**
     * 単一レコードの取得（findのエイリアス）
     *
     * @param array $params [
     *     'table' => string テーブル名,
     *     'joins' => array 結合定義 (optional),
     *     'conditions' => array 検索条件 (optional),
     *     'select' => array 取得カラム (optional),
     *     'orderBy' => array ソート条件 (optional),
     *     'groupBy' => array グループ化 (optional)
     * ]
     * @return mixed
     */
    public static function findOne(array $params)
    {
        $params['first'] = true;
        return self::find($params);
    }

    /**
     * RAW SQLを含むクエリの実行
     *
     * @param array $params [
     *     'table' => string メインテーブル名,
     *     'rawColumns' => array RAW SQL columns,
     *     'joins' => array 結合定義,
     *     'conditions' => array 検索条件 (optional),
     *     'groupBy' => array グループ化 (optional),
     *     'orderBy' => array ソート条件 (optional),
     *     'first' => bool 単一レコード取得フラグ (optional)
     * ]
     * @return \Illuminate\Support\Collection
     */
    public static function findWithRaw(array $params)
    {
        try {
            // パラメータの展開と初期値設定
            $table = $params['table'];
            $rawColumns = $params['rawColumns'];
            $joins = $params['joins'] ?? [];
            $conditions = $params['conditions'] ?? [];
            $groupBy = $params['groupBy'] ?? null;
            $orderBy = $params['orderBy'] ?? null;
            $first = $params['first'] ?? false;

            $query = DB::table($table);

            // SELECT句の構築
            $selectColumns = [];
            foreach ($rawColumns as $alias => $rawSql) {
                if (is_numeric($alias)) {
                    $selectColumns[] = DB::raw($rawSql);
                } else {
                    $selectColumns[] = DB::raw("$rawSql as $alias");
                }
            }
            $query->select($selectColumns);

            // JOINの処理
            foreach ($joins as $join) {
                $type = $join['type'] ?? 'left';
                $table = $join['table'];
                $joinConditions = $join['conditions'];

                $query->join($table, function($join) use ($joinConditions) {
                    $first = true;
                    foreach ($joinConditions as $column1 => $column2) {
                        if (is_array($column2)) {
                            $operator = $column2[0] ?? '=';
                            $val = $column2[1];
                            if ($first) {
                                $join->on($column1, $operator, $val);
                                $first = false;
                            } else {
                                $join->where($column1, $operator, $val);
                            }
                        } else {
                            if ($first) {
                                $join->on($column1, '=', $column2);
                                $first = false;
                            } else {
                                $join->where($column1, '=', $column2);
                            }
                        }
                    }
                }, null, null, $type);
            }

            // WHERE条件の処理
            foreach ($conditions as $key => $value) {
                // 検索条件の配列処理
                // 1. 通常の条件: ['column' => 'value'] → where column = 'value'
                // 2. 演算子指定: ['column' => ['>=', 100]] → where column >= 100
                // 3. NULL条件: ['column' => [null]] → where column is null
                // 4. NOT NULL条件: ['column' => ['not', null]] → where column is not null
                // 5. IN条件: ['column' => ['in', [1,2,3]]] → where column in (1,2,3)
                // 6. BETWEEN条件: ['column' => ['between', [1, 10]]] → where column between 1 and 10
                // 7. LIKE条件: ['column' => ['like', '%value%']] → where column like '%value%'
                if (is_array($value)) {
                    $operator = $value[0] ?? '=';
                    $val = $value[1] ?? null;

                    // 特殊な演算子の処理
                    switch (strtolower($operator)) {
                        case 'in':
                            $query->whereIn($key, $val);
                            break;
                        case 'not in':
                            $query->whereNotIn($key, $val);
                            break;
                        case 'between':
                            $query->whereBetween($key, $val);
                            break;
                        case 'not between':
                            $query->whereNotBetween($key, $val);
                            break;
                        case 'null':
                            $query->whereNull($key);
                            break;
                        case 'not null':
                            $query->whereNotNull($key);
                            break;
                        case 'like':
                        case 'not like':
                            $query->where($key, $operator, $val);
                            break;
                        case 'raw':
                            $query->whereRaw($val);
                            break;
                        default:
                            $query->where($key, $operator, $val);
                    }
                } else {
                    // 通常の等価条件
                    $query->where($key, $value);
                }
            }

            // GROUP BY の処理
            if ($groupBy) {
                $query->groupBy($groupBy);
            }

            // ORDER BY の処理
            if ($orderBy) {
                foreach ($orderBy as $column => $direction) {
                    $query->orderBy($column, $direction);
                }
            }

            // 削除フラグがある場合は自動的に条件に追加
            if (Schema::hasColumn($table, 'sakujo_flag')) {
                $query->where("$table.sakujo_flag", 0);
            }

            return $first ? $query->first() : $query->get();
        } catch (\Exception $e) {
            \Log::error('DatabaseManager findWithRaw error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * キャッシュキーを生成する
     *
     * @param string $method メソッド名
     * @param array $params パラメータ
     * @return string
     */
    private static function generateCacheKey(string $method, array $params): string
    {
        return 'db_' . $method . '_' . md5(json_encode($params));
    }

    /**
     * キャッシュからデータを取得または保存する
     *
     * @param string $key キャッシュキー
     * @param int $minutes キャッシュ時間（分）
     * @param callable $callback データ取得用コールバック
     * @return mixed
     */
    private static function remember(string $key, int $minutes, callable $callback)
    {
        return \Cache::remember($key, \Carbon\Carbon::now()->addMinutes($minutes), $callback);
    }

    /**
     * キャッシュを削除する
     *
     * @param string $table テーブル名
     * @return void
     */
    public static function clearCache(string $table): void
    {
        $keys = \Cache::get('db_cache_keys_' . $table, []);
        foreach ($keys as $key) {
            \Cache::forget($key);
        }
        \Cache::forget('db_cache_keys_' . $table);
    }

    /**
     * キャッシュキーをテーブルに関連付けて保存
     *
     * @param string $table テーブル名
     * @param string $key キャッシュキー
     * @return void
     */
    private static function saveCacheKey(string $table, string $key): void
    {
        $keys = \Cache::get('db_cache_keys_' . $table, []);
        if (!in_array($key, $keys)) {
            $keys[] = $key;
            \Cache::forever('db_cache_keys_' . $table, $keys);
        }
    }

    /**
     * find実行処理
     *
     * @param array $params
     * @return mixed
     */
    private static function executeFind(array $params)
    {
        try {
            // パラメータの展開と初期値設定
            $table = $params['table'];
            $joins = $params['joins'] ?? [];
            $conditions = $params['conditions'] ?? [];
            $select = $params['select'] ?? ['*'];
            $orderBy = $params['orderBy'] ?? null;
            $groupBy = $params['groupBy'] ?? null;
            $first = $params['first'] ?? false;

            $query = DB::table($table)->select($select);

            // JOINの処理
            foreach ($joins as $join) {
                $type = $join['type'] ?? 'left';
                $table = $join['table'];
                $joinConditions = $join['conditions'];

                $query->join($table, function($join) use ($joinConditions) {
                    $first = true;
                    foreach ($joinConditions as $column1 => $column2) {
                        if (is_array($column2)) {
                            $operator = $column2[0] ?? '=';
                            $val = $column2[1];
                            if ($first) {
                                $join->on($column1, $operator, $val);
                                $first = false;
                            } else {
                                $join->where($column1, $operator, $val);
                            }
                        } else {
                            if ($first) {
                                $join->on($column1, '=', $column2);
                                $first = false;
                            } else {
                                $join->where($column1, '=', $column2);
                            }
                        }
                    }
                }, null, null, $type);
            }

            // WHERE条件の処理
            foreach ($conditions as $key => $value) {
                // 検索条件の配列処理
                // 1. 通常の条件: ['column' => 'value'] → where column = 'value'
                // 2. 演算子指定: ['column' => ['>=', 100]] → where column >= 100
                // 3. NULL条件: ['column' => [null]] → where column is null
                // 4. NOT NULL条件: ['column' => ['not', null]] → where column is not null
                // 5. IN条件: ['column' => ['in', [1,2,3]]] → where column in (1,2,3)
                // 6. BETWEEN条件: ['column' => ['between', [1, 10]]] → where column between 1 and 10
                // 7. LIKE条件: ['column' => ['like', '%value%']] → where column like '%value%'
                if (is_array($value)) {
                    $operator = $value[0] ?? '=';
                    $val = $value[1] ?? null;

                    // 特殊な演算子の処理
                    switch (strtolower($operator)) {
                        case 'in':
                            $query->whereIn($key, $val);
                            break;
                        case 'not in':
                            $query->whereNotIn($key, $val);
                            break;
                        case 'between':
                            $query->whereBetween($key, $val);
                            break;
                        case 'not between':
                            $query->whereNotBetween($key, $val);
                            break;
                        case 'null':
                            $query->whereNull($key);
                            break;
                        case 'not null':
                            $query->whereNotNull($key);
                            break;
                        case 'like':
                        case 'not like':
                            $query->where($key, $operator, $val);
                            break;
                        case 'raw':
                            $query->whereRaw($val);
                            break;
                        default:
                            $query->where($key, $operator, $val);
                    }
                } else {
                    // 通常の等価条件
                    $query->where($key, $value);
                }
            }

            // GROUP BY の処理
            if ($groupBy) {
                $query->groupBy($groupBy);
            }

            // ORDER BY の処理
            if ($orderBy) {
                foreach ($orderBy as $column => $direction) {
                    $query->orderBy($column, $direction);
                }
            }

            // 削除フラグがある場合は自動的に条件に追加
            if (Schema::hasColumn($table, 'sakujo_flag')) {
                $query->where("$table.sakujo_flag", 0);
            }

            return $first ? $query->first() : $query->get();
        } catch (\Exception $e) {
            \Log::error('DatabaseManager find error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * save実行処理
     *
     * @param array $params
     * @return bool
     */
    private static function executeSave(array $params): bool
    {
        try {
            // パラメータの展開
            $table = $params['table'];
            $data = $params['data'];
            $conditions = $params['conditions'] ?? null;
            $userId = $params['userId'];

            // 現在日時の取得
            $now = Carbon::now();
            $today = (int)$now->format('Ymd');
            $time = (int)$now->format('His');

            // データが多次元配列かどうかをチェック
            $isMultiple = isset($data[0]) && is_array($data[0]);

            if ($isMultiple) {
                // 一括登録の場合
                $insertDataList = array_map(function ($item) use ($today, $time, $userId) {
                    return array_merge($item, [
                        'toroku_ymd' => $today,
                        'toroku_hms' => $time,
                        'toroku_user_id' => $userId,
                        'koshin_ymd' => $today,
                        'koshin_hms' => $time,
                        'koshin_user_id' => $userId
                    ]);
                }, $data);

                return DB::table($table)->insert($insertDataList);
            } else {
                // 単一レコードの場合
                if ($conditions) {
                    // レコードの存在確認
                    $exists = DB::table($table);
                    foreach ($conditions as $key => $value) {
                        $exists->where($key, $value);
                    }

                    if ($exists->exists()) {
                        // 更新の場合
                        $updateData = array_merge($data, [
                            'koshin_ymd' => $today,
                            'koshin_hms' => $time,
                            'koshin_user_id' => $userId
                        ]);

                        $query = DB::table($table);
                        foreach ($conditions as $key => $value) {
                            $query->where($key, $value);
                        }
                        return $query->update($updateData);
                    }
                }

                // 新規登録の場合
                $insertData = array_merge($data, [
                    'toroku_ymd' => $today,
                    'toroku_hms' => $time,
                    'toroku_user_id' => $userId,
                    'koshin_ymd' => $today,
                    'koshin_hms' => $time,
                    'koshin_user_id' => $userId
                ]);

                return DB::table($table)->insert($insertData);
            }
        } catch (\Exception $e) {
            \Log::error('DatabaseManager save error: ' . $e->getMessage());
            throw $e;
        }
    }
} 