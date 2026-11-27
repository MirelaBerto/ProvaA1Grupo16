<?php
    // Campos do formulário de perfume. Se $perfume existir, os campos já vêm preenchidos (tela de alteração).
    $valor = function ($campo) use (&$perfume) {
        return isset($perfume[$campo]) ? h($perfume[$campo]) : "";
    };
    $fragrancias = array("Amadeirado", "Aquático", "Cítrico", "Floral", "Frutal", "Oriental");
?>
            <div class="row">
                <div class="input-field col s12 m6">
                    <input type="text" id="perNome" name="perNome" maxlength="100" value="<?php echo $valor("perNome"); ?>" required>
                    <label for="perNome">Nome do Perfume</label>
                </div>
                <div class="input-field col s12 m6">
                    <input type="text" id="perMarca" name="perMarca" maxlength="60" value="<?php echo $valor("perMarca"); ?>" required>
                    <label for="perMarca">Marca</label>
                </div>
            </div>
            <div class="row">
                <div class="input-field col s12 m6">
                    <select id="perFragrancia" name="perFragrancia" required>
                        <?php foreach ($fragrancias as $fragrancia) { ?>
                            <option value="<?php echo $fragrancia; ?>" <?php echo ($valor("perFragrancia") == $fragrancia) ? "selected" : ""; ?>><?php echo $fragrancia; ?></option>
                        <?php } ?>
                    </select>
                    <label>Família Olfativa (Fragrância)</label>
                </div>
                <div class="input-field col s12 m6">
                    <input type="number" id="perVolume" name="perVolume" min="1" value="<?php echo $valor("perVolume"); ?>" required>
                    <label for="perVolume">Volume (ml)</label>
                </div>
            </div>
            <div class="row">
                <div class="input-field col s12 m6">
                    <input type="number" id="perPreco" name="perPreco" min="0" step="0.01" value="<?php echo $valor("perPreco"); ?>" required>
                    <label for="perPreco">Preço (R$)</label>
                </div>
                <div class="input-field col s12 m6">
                    <input type="date" id="perDataFabricacao" name="perDataFabricacao" value="<?php echo $valor("perDataFabricacao"); ?>" required>
                    <label for="perDataFabricacao" class="active">Data de Fabricação</label>
                </div>
            </div>
