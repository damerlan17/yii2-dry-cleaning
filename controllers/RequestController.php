<?php

namespace app\controllers;

use app\models\Request;
use app\models\RequestSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

use Yii;
use yii\filters\AccessControl;

/**
 * RequestController implements the CRUD actions for Request model.
 */
class RequestController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'receipt'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update', 'delete'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return (int) Yii::$app->user->identity->role === 1;
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ]);
    }

    /**
     * Lists all Request models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new RequestSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        if ((int) Yii::$app->user->identity->role !== 1) {
            $dataProvider->query->andWhere([
                'user_id' => Yii::$app->user->id,
            ]);
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Request model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionReceipt($id)
    {
        if (\Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $model = $this->findModel($id);
        $user = \Yii::$app->user;

        // Квитанцию видит администратор или владелец заявки.
        if (
            (int) $user->identity->role !== 1
            && (int) $model->user_id !== (int) $user->id
        ) {
            throw new \yii\web\ForbiddenHttpException('Нет доступа.');
        }

        if (
            $model->status?->name !== 'Готово'
            || empty($model->completed_at)
        ) {
            throw new \yii\web\BadRequestHttpException(
                'Сначала установите статус «Готова» и дату выполнения.'
            );
        }

        return $this->renderPartial('receipt', [
            'model' => $model,
        ]);
    }
    /**
     * Creates a new Request model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Request();

        if ($model->load($this->request->post())) {
            if ((int) Yii::$app->user->identity->role !== 1) {
                $model->user_id = Yii::$app->user->id;
                $model->recived_at = date('Y-m-d H:i:s');
                $model->completed_at = null;

                $status = \app\models\Status::findOne(['name' => 'Новая']);
                $service = \app\models\Service::findOne([
                    'id' => $model->service_id,
                ]);

                if ($status === null) {
                    throw new \yii\web\ServerErrorHttpException(
                        'Добавьте в таблицу status статус «Новая».'
                    );
                }

                $model->status_id = $status->id;
                $model->cost = $service?->price;
            }

            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Request model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Request model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Request model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Request the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $query = Request::find()->where(['id' => $id]);

        if ((int) Yii::$app->user->identity->role !== 1) {
            $query->andWhere([
                'user_id' => Yii::$app->user->id,
            ]);
        }

        $model = $query->one();

        if ($model === null) {
            throw new NotFoundHttpException('Заявка не найдена.');
        }

        return $model;
    }
}
