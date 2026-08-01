<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\Library;

class LibraryController extends Controller
{
    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest) {
            $this->redirect(['auth/login'])->send();
            return false;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $userId = Yii::$app->user->id;
        $libraryItems = Library::find()->where(['id_user' => $userId])->joinWith('book')->all();

        // Helper perhitungan "... days ago"
        $daysAgoData = [];
        foreach ($libraryItems as $item) {
            // Cek apakah kolom updated_at ada di tabel, jika tidak pakai fallback book_created_at
            $lastUpdated = isset($item->updated_at) ? $item->updated_at : $item->book->book_created_at;
            $diff = time() - strtotime($lastUpdated);
            $days = floor($diff / (60 * 60 * 24));
            $daysAgoData[$item->id_library] = ($days <= 0) ? 'Today' : $days . ' days ago';
        }

        return $this->render('index', [
            'libraryItems' => $libraryItems,
            'daysAgoData' => $daysAgoData,
        ]);
    }

    public function actionUpdateProgress()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (Yii::$app->request->isPost) {
            $idBook = Yii::$app->request->post('id_book');
            $currentPage = (int) Yii::$app->request->post('current_page');
            $userId = Yii::$app->user->id;

            $library = Library::findOne(['id_user' => $userId, 'id_book' => $idBook]);
            if ($library) {
                $library->last_read = $currentPage;
                $totalPage = $library->book->total_page ?? 1;

                // Otomatis deteksi Complete jika mencapai halaman terakhir
                if ($currentPage >= $totalPage) {
                    $library->setStatusToCompleted();
                } else {
                    $library->setStatusToReading();
                }

                if ($library->save(false)) {
                    return [
                        'success' => true,
                        'status' => $library->status,
                        'last_read' => $library->last_read
                    ];
                }
            }
        }
        return ['success' => false];
    }

    public function actionToggleStatus($id)
    {
        $library = Library::findOne(['id_library' => $id, 'id_user' => Yii::$app->user->id]);
        if ($library) {
            if ($library->isStatusReading()) {
                $library->setStatusToCompleted();
                $library->last_read = $library->book->total_page;
            } else {
                $library->setStatusToReading();
                $library->last_read = 1;
            }
            $library->save(false);
        }
        return $this->redirect(['index']);
    }

    public function actionDelete($id)
    {
        $library = Library::findOne(['id_library' => $id, 'id_user' => Yii::$app->user->id]);
        if ($library && $library->delete()) {
            Yii::$app->session->setFlash('success', 'Riwayat membaca berhasil dihapus.');
        }
        return $this->redirect(['index']);
    }
}
