<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Finanças</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>

    <?php
        require_once '../backend/conexao.php';
        
        // Inicializa o saldo total
        $saldo_total = 0;

        // Comando SQL para buscar todas as transações, da mais recente para a mais antiga
        $sql = "SELECT * FROM transacoes ORDER BY data DESC";
        $resultado = $conexao->query($sql);
    ?>

    <header>
        <h1>Meu Gerenciador de Finanças</h1>
    </header>

    <main>
        <section class="saldo-geral">
            <h2>Saldo Atual:</h2>
            <p id="saldo">
                <?php
                    // Recalcula o saldo total com a lógica correta
                    if ($resultado->num_rows > 0) {
                        $resultado_para_calculo = $conexao->query($sql);
                        while($linha_calc = $resultado_para_calculo->fetch_assoc()) {
                            if ($linha_calc["tipo"] == 'receita') {
                                $saldo_total += $linha_calc["valor"];
                            } else {
                                $saldo_total -= $linha_calc["valor"];
                            }
                        }
                    }
                    $classe_saldo = ($saldo_total >= 0) ? 'receita' : 'despesa';
                    echo "<span class='{$classe_saldo}'>R$ " . number_format($saldo_total, 2, ',', '.') . "</span>";
                ?>
            </p>
        </section>

        <section class="formulario">
            <h2>Adicionar Nova Transação</h2>
            <form action="../backend/processa_transacao.php" method="POST">
                <div class="campo">
                    <label for="descricao">Descrição:</label>
                    <input type="text" id="descricao" name="descricao" required>
                </div>
                
                <div class="campo">
                    <label for="valor">Valor:</label>
                    <input type="number" id="valor" name="valor" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="tipo">Tipo:</label>
                    <select id="tipo" name="tipo" required>
                        <option value="receita">Receita (+)</option>
                        <option value="despesa">Despesa (-)</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="categoria">Categoria:</label>
                    <input type="text" id="categoria" name="categoria">
                </div>
                
                <button type="submit">Salvar Transação</button>
            </form>
        </section>

        <section class="extrato">
            <h2>Extrato de Transações</h2>
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Categoria</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if ($resultado->num_rows > 0) {
                            $resultado->data_seek(0);
                            while($linha = $resultado->fetch_assoc()) {
                                $valor_formatado = number_format($linha["valor"], 2, ',', '.');
                                $tipo_classe = ($linha["tipo"] == 'receita') ? 'receita' : 'despesa';

                                echo "
                                <tr>
                                    <td>" . $linha["data"] . "</td>
                                    <td>" . $linha["descricao"] . "</td>
                                    <td class='{$tipo_classe}'>" . ucfirst($linha["tipo"]) . "</td>
                                    <td class='{$tipo_classe}'>R$ " . $valor_formatado . "</td>
                                    <td>" . $linha["categoria"] . "</td>
                                     <a href='../backend/excluir_transacao.php?id=" . $linha['id'] . "'>Excluir</a>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Nenhuma transação encontrada.</td></tr>";
                        }
                        $conexao->close();
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Gerenciador de Finanças. Todos os direitos reservados.</p>
    </footer>

    <script src="../js/script.js"></script>
</body>
</html>