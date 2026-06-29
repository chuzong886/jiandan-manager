<?php
class HomeController extends Controller {
    public function index() {
        View::renderWithoutLayout('home/index');
    }
}
