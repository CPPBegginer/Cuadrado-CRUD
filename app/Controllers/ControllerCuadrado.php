<?php
class MensajeController extends Controllers {

    public function index() {
        $cuadrado = Cuadrado::list();
        $this->view('cuadrado/index', compact('cuadrado'));
    }

    public function create() { 
        $this->view('cuadrado/create'); 
    }

    public function store() {
        try {
            $lado = trim($_POST['lado'] ?? '');
            $area = trim($_POST['area'] ?? '');
            $perimetro = trim($_POST['perimetro'] ?? '');
            $fecha = trim($_POST['fecha'] ?? '');

            if ($lado === '' || $area === '' || $perimetro === '') {
                throw new RuntimeException('Todos los campos son obligatorios.');
            }
            if (!is_numeric($lado) || !is_numeric($area) || !is_numeric($perimetro)) {
                throw new RuntimeException('Los campos lado, área y perímetro deben ser numéricos.');
            }

            $id = Cuadrado::create([
                'lado' => $lado,
                'area' => $area,
                'perimetro' => $perimetro,
                'fecha' => $fecha
            ]);

            $this->redirect('/cuadrado/show?id=' . $id);
        } catch (Throwable $e) {
            $error = $e->getMessage();
            $this->view('cuadrado/create', compact('error'));
        }
    }

    public function show() {
        $id = (int)($_GET['id'] ?? 0);
        $cuadrado = $id ? Cuadrado::find($id) : null;
        if (!$cuadrado) {
            http_response_code(404);
            echo 'Elemento no encontrado';
            return;
        }
        $this->view('cuadrado/show', compact('cuadrado'));
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $cuadrado = $id ? Cuadrado::find($id) : null;
        if (!$cuadrado) {
            http_response_code(404);
            echo 'Elemento no encontrado';
            return;
        }
        $this->view('cuadrado/edit', compact('cuadrado'));
    }

    public function update() {
        try {
            $id = (int)($_POST['id'] ?? 0);
            $orig = Cuadrado::find($id);
            if (!$orig) throw new RuntimeException('Elemento no existe.');

            $lado = trim($_POST['lado'] ?? '');
            $area = trim($_POST['area'] ?? '');
            $perimetro = trim($_POST['perimetro'] ?? '');
            $fecha = trim($_POST['fecha'] ?? '');

            if ($lado === '' || $area === '' || $perimetro === '' || $fecha === '') {
                throw new RuntimeException('Todos los campos son obligatorios.');
            }
            if (!is_numeric($lado) || !is_numeric($area) || !is_numeric($perimetro)) {
                throw new RuntimeException('Los campos lado, área y perímetro deben ser numéricos.');
            }

            Cuadrado::update($id, [
                'lado' => $lado,
                'area' => $area,
                'perimetro' => $perimetro,
                'fecha' => $fecha
            ]);

            $this->redirect('/cuadrado/show?id=' . $id);
        } catch (Throwable $e) {
            $error = $e->getMessage();
            $cuadrado = [
                'id' => $_POST['id'] ?? 0,
                'lado' => $_POST['lado'] ?? '',
                'area' => $_POST['area'] ?? '',
                'perimetro' => $_POST['perimetro'] ?? '',
                'fecha' => $_POST['fecha'] ?? null
            ];
            $this->view('cuadrado/edit', compact('cuadrado', 'error'));
        }
    }

    public function destroy() {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            Cuadrado::delete($id);
        }
        $this->redirect('/cuadrado');
    }
}
