<?php

namespace app\controllers;

use yii\web\Controller;
use yii\web\Response;
use Yii;

class Backend1TokenController extends Controller
{
    private $token = 'my-secret-token';

    private function checkToken()
    {
        // Header orqali kelgan token
        $headerToken = Yii::$app->request->headers->get('Authorization');

        // Brauzer uchun query orqali kelgan token
        $queryToken = Yii::$app->request->get('token');

        // Agar header yoki query'dan biri to‘g‘ri bo‘lsa → davom etadi
        if (
            $headerToken === 'Bearer ' . $this->token ||
            $queryToken === $this->token
        ) {
            return;
        }

        // Aks holda 401 qaytaradi
        Yii::$app->response->statusCode = 401;
        Yii::$app->response->format = Response::FORMAT_JSON;
        echo json_encode([
            'error' => 'Unauthorized'
        ]);
        Yii::$app->end();
    }

    public function actionPing()
    {
        $this->checkToken();
        Yii::$app->response->format = Response::FORMAT_JSON;

        return [
            'message' => 'pong'
        ];
    }
    public function actionWeather()
    {
        $this->checkToken();
        Yii::$app->response->format = Response::FORMAT_JSON;

        return [
            'temp' => '25°C',
            'humidity' => '60%'
        ];
    }
}

