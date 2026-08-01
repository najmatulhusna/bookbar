<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use app\models\BookDetail;
use app\models\BookChapter;
use app\models\Genres;

class AdminController extends Controller
{
    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'admin') {
            throw new ForbiddenHttpException('Akses ditolak.');
        }
        return parent::beforeAction($action);
    }

    public function actionBookList()
    {
        $books = BookDetail::find()->orderBy(['book_created_at' => SORT_DESC])->all();
        return $this->render('book-list', ['books' => $books]);
    }

    public function actionAddBook()
    {
        $book = new BookDetail();
        $genres = Genres::find()->all();
        return $this->render('add-book', ['book' => $book, 'genres' => $genres]);
    }

    public function actionPublish()
    {
        $book = new BookDetail();
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('BookDetail');
            $book->title = $post['title'] ?? '';
            $book->author = $post['author'] ?? '';
            $book->id_genres = $post['id_genres'] ?? null;
            $book->synopsis = $post['synopsis'] ?? '';
            $book->total_page = (int)($post['total_page'] ?? 1);

            // Upload Cover & File PDF
            $cover = UploadedFile::getInstance($book, 'cover');
            if ($cover) {
                $coverName = time() . '_c.' . $cover->extension;
                $cover->saveAs(Yii::getAlias('@webroot/uploads/covers/') . $coverName);
                $book->cover = $coverName;
            }

            $pdf = UploadedFile::getInstance($book, 'file');
            if ($pdf) {
                $pdfName = time() . '_b.' . $pdf->extension;
                $pdf->saveAs(Yii::getAlias('@webroot/uploads/books/') . $pdfName);
                $book->file = $pdfName;
            }

            if ($book->save()) {
                // Simpan Chapters dinamis jika ada
                $chapters = Yii::$app->request->post('Chapters', []);
                foreach ($chapters as $index => $chap) {
                    if (!empty($chap['title']) && !empty($chap['page'])) {
                        $c = new BookChapter();
                        $c->id_book = $book->id_book;
                        $c->chapter_title = $chap['title'];
                        $c->page = (int)$chap['page'];
                        $c->chapter_number = $index + 1;
                        $c->save(false);
                    }
                }
                Yii::$app->session->setFlash('success', 'Buku berhasil diterbitkan.');
                return $this->redirect(['book-list']);
            }
        }
        return $this->redirect(['add-book']);
    }

    public function actionUpdateBook($id)
    {
        $book = BookDetail::findOne($id);
        if (!$book) throw new NotFoundHttpException('Buku tidak ditemukan.');
        $genres = Genres::find()->all();
        return $this->render('update-book', ['book' => $book, 'genres' => $genres]);
    }

    public function actionUpdatePublish($id)
    {
        $book = BookDetail::findOne($id);
        if (!$book) throw new NotFoundHttpException();

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('BookDetail');
            $book->title = $post['title'] ?? $book->title;
            $book->author = $post['author'] ?? $book->author;
            $book->id_genres = $post['id_genres'] ?? $book->id_genres;
            $book->synopsis = $post['synopsis'] ?? $book->synopsis;
            $book->total_page = (int)($post['total_page'] ?? $book->total_page);

            // Ganti Cover jika ada berkas baru
            $cover = UploadedFile::getInstance($book, 'cover');
            if ($cover) {
                if ($book->cover) @unlink(Yii::getAlias('@webroot/uploads/covers/') . $book->cover);
                $coverName = time() . '_c.' . $cover->extension;
                $cover->saveAs(Yii::getAlias('@webroot/uploads/covers/') . $coverName);
                $book->cover = $coverName;
            }

            // Ganti PDF jika ada berkas baru
            $pdf = UploadedFile::getInstance($book, 'file');
            if ($pdf) {
                if ($book->file) @unlink(Yii::getAlias('@webroot/uploads/books/') . $book->file);
                $pdfName = time() . '_b.' . $pdf->extension;
                $pdf->saveAs(Yii::getAlias('@webroot/uploads/books/') . $pdfName);
                $book->file = $pdfName;
            }

            if ($book->save()) {
                Yii::$app->session->setFlash('success', 'Data buku berhasil diupdate.');
                return $this->redirect(['book-list']);
            }
        }
        return $this->redirect(['update-book', 'id' => $id]);
    }

    public function actionDeleteBook($id)
    {
        $book = BookDetail::findOne($id);
        if ($book) {
            if ($book->cover) @unlink(Yii::getAlias('@webroot/uploads/covers/') . $book->cover);
            if ($book->file) @unlink(Yii::getAlias('@webroot/uploads/books/') . $book->file);
            $book->delete();
            Yii::$app->session->setFlash('success', 'Buku berhasil dihapus.');
        }
        return $this->redirect(['book-list']);
    }
}
