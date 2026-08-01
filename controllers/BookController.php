<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\data\Pagination;
use app\models\BookDetail;
use app\models\Genres;
use app\models\Comments;
use app\models\Ratings;
use app\models\Authors;
use app\models\Library;

class BookController extends Controller
{
    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest) {
            $this->redirect(['auth/login'])->send();
            return false;
        }
        return parent::beforeAction($action);
    }

    /**
     * Dashboard: Menampilkan buku teranyar & terpopuler
     */
    public function actionDashboard()
    {
        $newestBooks = BookDetail::find()
            ->orderBy(['book_created_at' => SORT_DESC])
            ->limit(4)
            ->all();

        $trendingBooks = BookDetail::find()
            ->leftJoin('library', 'library.id_book = book_detail.id_book')
            ->select(['book_detail.*', 'COUNT(library.id_library) AS read_count'])
            ->groupBy('book_detail.id_book')
            ->orderBy(['read_count' => SORT_DESC])
            ->limit(4)
            ->all();

        return $this->render('dashboard', [
            'newestBooks' => $newestBooks,
            'trendingBooks' => $trendingBooks,
        ]);
    }

    /**
     * Catalog: Pencarian, Filter, Sorting, dan Pagination Dinamis
     */
    public function actionCatalog()
    {
        $genres = Genres::find()->all();
        $query = BookDetail::find()->joinWith('genres');

        $search = Yii::$app->request->get('search');
        if (!empty($search)) {
            $query->andWhere(['or',
                ['like', 'book_detail.title', $search],
                ['like', 'book_detail.author', $search]
            ]);
        }

        $selectedGenre = Yii::$app->request->get('genre_id');
        if (!empty($selectedGenre)) {
            $query->andWhere(['book_detail.id_genres' => $selectedGenre]);
        }

        $sort = Yii::$app->request->get('sort', 'newest');
        if ($sort === 'alphabetical') {
            $query->orderBy(['book_detail.title' => SORT_ASC]);
        } else {
            $query->orderBy(['book_detail.book_created_at' => SORT_DESC]);
        }

        $countQuery = clone $query;
        $pages = new Pagination([
            'totalCount' => $countQuery->count(),
            'pageSize' => 6,
            'forcePageParam' => false,
            'pageSizeParam' => false,
        ]);

        $books = $query->offset($pages->offset)
            ->limit($pages->limit)
            ->all();

        return $this->render('catalog', [
            'genres' => $genres,
            'books' => $books,
            'pages' => $pages,
            'search' => $search,
            'selectedGenre' => $selectedGenre,
            'sort' => $sort,
        ]);
    }

    /**
     * Menampilkan daftar buku berdasarkan genre
     */
    public function actionGenre($id)
    {
        $genre = Genres::findOne($id);
        if (!$genre) {
            throw new NotFoundHttpException('Genre tidak ditemukan.');
        }

        $books = BookDetail::find()->where(['id_genres' => $id])->all();
        return $this->render('genre-books', [
            'genre' => $genre,
            'books' => $books,
        ]);
    }

    /**
     * Menampilkan Detail Buku
     */
    public function actionDetail($id)
    {
        $book = BookDetail::findOne($id);
        if (!$book) {
            throw new NotFoundHttpException('Buku tidak ditemukan.');
        }

        $comments = Comments::find()
            ->where(['id_book' => $id])
            ->orderBy(['comment_created_at' => SORT_DESC])
            ->all();

        $averageRating = Ratings::find()->where(['id_book' => $id])->average('rating') ?? 0;
        $goodCount = Ratings::find()->where(['id_book' => $id, 'recommendation' => Ratings::RECOMMENDATION_GOOD])->count();
        $badCount = Ratings::find()->where(['id_book' => $id, 'recommendation' => Ratings::RECOMMENDATION_BAD])->count();

        $userRating = Ratings::findOne(['id_book' => $id, 'id_user' => Yii::$app->user->id]) ?? new Ratings();

        return $this->render('detail', [
            'book' => $book,
            'comments' => $comments,
            'averageRating' => round($averageRating, 1),
            'goodCount' => $goodCount,
            'badCount' => $badCount,
            'userRating' => $userRating,
        ]);
    }

    /**
     * Membaca Buku PDF (Sistem Perekaman Progres Aman)
     */
    public function actionRead($id)
    {
        $book = BookDetail::findOne($id);
        if (!$book) {
            throw new NotFoundHttpException('Buku tidak ditemukan.');
        }

        $userId = Yii::$app->user->id;

        $library = Library::findOne(['id_user' => $userId, 'id_book' => $id]);
        if (!$library) {
            $library = new Library();
            $library->id_user = $userId;
            $library->id_book = $id;
            $library->last_read = 1;
            $library->status = Library::STATUS_READING;
        }

        // PERBAIKAN: Cek ketersediaan kolom terlebih dahulu sebelum melakukan penulisan data ke model
        if ($library->hasAttribute('updated_at')) {
            $library->updated_at = date('Y-m-d H:i:s');
        }
        $library->save(false);

        return $this->render('read', [
            'book' => $book,
            'library' => $library,
            'chapters' => $book->bookChapters
        ]);
    }

    /**
     * Menyajikan file PDF secara aman melalui HTTP Response Inline
     */
    public function actionStreamPdf($id)
    {
        $book = BookDetail::findOne($id);
        if (!$book || !$book->file) {
            throw new NotFoundHttpException('File tidak ditemukan.');
        }

        $filePath = Yii::getAlias('@webroot/uploads/books/') . $book->file;

        if (file_exists($filePath)) {
            return Yii::$app->response->sendFile($filePath, $book->file, [
                'inline' => true,
                'mimeType' => 'application/pdf'
            ]);
        }

        throw new NotFoundHttpException('File fisik tidak ditemukan di server.');
    }

    /**
     * Menampilkan Profil Penulis (Author)
     */
    public function actionAuthor($id = null, $name = null)
    {
        if ($id !== null) {
            $author = Authors::findOne($id);
        } elseif ($name !== null) {
            $author = Authors::findOne(['name_author' => $name]);
            
            if (!$author) {
                $author = new Authors();
                $author->name_author = $name;
                $author->bio = "Penulis berbakat yang telah merilis karya terbaiknya di perpustakaan Bookbar.";
                $author->save(false);
            }
        }

        if (!$author) {
            throw new NotFoundHttpException('Profil penulis tidak ditemukan.');
        }

        $books = BookDetail::find()->where(['author' => $author->name_author])->all();

        return $this->render('author', [
            'author' => $author,
            'books' => $books,
        ]);
    }

    /**
     * Menambahkan Komentar
     */
    public function actionAddComment($id)
    {
        $comment = new Comments();
        if (Yii::$app->request->isPost) {
            $comment->id_user = Yii::$app->user->id;
            $comment->id_book = $id;
            $comment->comment_text = Yii::$app->request->post('comment_text');
            if ($comment->save()) {
                Yii::$app->session->setFlash('success', 'Komentar ditambahkan!');
            }
        }
        return $this->redirect(['detail', 'id' => $id]);
    }

    /**
     * Memberikan Rating
     */
    public function actionRate($id)
    {
        if (Yii::$app->request->isPost) {
            $userId = Yii::$app->user->id;
            $rating = Ratings::findOne(['id_book' => $id, 'id_user' => $userId]) ?? new Ratings();
            $rating->id_book = $id;
            $rating->id_user = $userId;
            $rating->rating = (int)Yii::$app->request->post('rating');
            $rating->recommendation = Yii::$app->request->post('recommendation');
            if ($rating->save()) {
                Yii::$app->session->setFlash('success', 'Ulasan disimpan!');
            }
        }
        return $this->redirect(['detail', 'id' => $id]);
    }
}