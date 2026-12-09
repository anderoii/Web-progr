<?php
class AdController extends Controller
{
    public function index(): void
    {
        $this->render('ads/v_index', [
            'title' => 'Оголошення', 'items' => Ad::all($this->pdo),
        ]);
    }

    public function show(int $id): void
    {
        $item = Ad::find($this->pdo, $id);
        if ($item === null) {
            $this->error(404, 'Оголошення не знайдено.');
            return;
        }
        $this->render('ads/v_show', [
            'title' => $item->title, 'item' => $item, 'category' => $item->category(),
        ]);
    }
}
