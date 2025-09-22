<?php
class Form {
    private $form;
    private $fields = [];

    // buka form
    public function open($action, $method = "post") {
        $this->form = "<form action='$action' method='$method'>";
    }

    // tambah input text
    public function addText($name, $label) {
        $this->fields[] = "<p><label>$label<br><input type='text' name='$name' required></label></p>";
    }

    // tambah input number
    public function addNumber($name, $label) {
        $this->fields[] = "<p><label>$label<br><input type='number' name='$name' required></label></p>";
    }

    // tambah select (dropdown)
    public function addSelect($name, $label, $options = []) {
        $html = "<p><label>$label<br><select name='$name' required>";
        foreach ($options as $value) {
            $html .= "<option value='$value'>$value</option>";
        }
        $html .= "</select></label></p>";
        $this->fields[] = $html;
    }

    // tambah checkbox
    public function addCheckbox($name, $label, $value) {
        $this->fields[] = "<label><input type='checkbox' name='{$name}[]' value='$value'> $label</label><br>";
    }

    // tambah radio
    public function addRadio($name, $label, $value, $checked = false) {
        $check = $checked ? "checked" : "";
        $this->fields[] = "<label><input type='radio' name='$name' value='$value' $check> $label</label><br>";
    }

    // tambah textarea
    public function addTextarea($name, $label) {
        $this->fields[] = "<p><label>$label<br><textarea name='$name'></textarea></label></p>";
    }

    // tombol submit
    public function addSubmit($label) {
        $this->fields[] = "<p><button type='submit'>$label</button></p>";
    }

    // tampilkan form
    public function display() {
        echo $this->form;
        foreach ($this->fields as $field) {
            echo $field;
        }
        echo "</form>";
    }
}
?>
