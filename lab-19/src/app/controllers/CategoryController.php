<?php
class CategoryController extends Controller
{
    public function index(): void
    {
        $this->render('categories/v_index', [
            'title' => 'Категорії', 'items' => Category::all($this->pdo),
        ]);
    }

    public function show(int $id): void
    {
        $item = Category::find($this->pdo, $id);
        if ($item === null) {
            $this->error(404, 'Категорію не знайдено.');
            return;
        }
        $this->render('categories/v_show', [
            'title' => $item->name, 'item' => $item, 'ads' => $item->ads(),
        ]);
    }

    public function create(): void
    {
        $this->render('categories/v_form', ['title' => 'Нова категорія', 'item' => null, 'name' => '', 'error' => '']);
    }

    public function edit(int $id): void
    {
        $item = Category::find($this->pdo, $id);
        if ($item === null) {
            $this->error(404, 'Категорію не знайдено.');
            return;
        }
        $this->render('categories/v_form', ['title' => 'Редагування категорії', 'item' => $item, 'name' => $item->name, 'error' => '']);
    }

    public function store(): void
    {
        if (!$this->checkCsrf()) {
            return;
        }
        $name = $this->readName();
        if ($name === null) {
            $this->invalidForm(null);
            return;
        }
        $item = Category::create($this->pdo, ['name' => $name]);
        $this->redirect(url('categories', 'show', $item->id));
    }

    public function update(int $id): void
    {
        if (!$this->checkCsrf()) {
            return;
        }
        $item = Category::find($this->pdo, $id);
        if ($item === null) {
            $this->error(404, 'Категорію не знайдено.');
            return;
        }
        $name = $this->readName();
        if ($name === null) {
            $this->invalidForm($item);
            return;
        }
        $item->name = $name;
        $item->save();
        $this->redirect(url('categories', 'show', $id));
    }

    public function delete(int $id): void
    {
        if (!$this->checkCsrf()) {
            return;
        }
        $item = Category::find($this->pdo, $id);
        if ($item === null) {
            $this->error(404, 'Категорію не знайдено.');
            return;
        }
        $item->delete();
        $this->redirect(url('categories'));
    }

    private function readName(): ?string
    {
        $name = $_POST['name'] ?? '';
        if (!is_string($name)) {
            return null;
        }
        $name = trim($name);
        return preg_match('/\A.{1,80}\z/us', $name) ? $name : null;
    }

    private function invalidForm(?Category $item): void
    {
        http_response_code(422);
        $name = is_string($_POST['name'] ?? null) ? $_POST['name'] : '';
        $this->render('categories/v_form', [
            'title' => 'Перевірте назву', 'item' => $item, 'name' => $name,
            'error' => 'Назва має містити від 1 до 80 символів.',
        ]);
    }
}
