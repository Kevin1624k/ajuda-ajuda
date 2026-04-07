<?php


function exibirDadosUsuario($user_data) {
    
 if($user_data ) {
    echo "<table border='1'>";
    echo "<tr><th>Nome</th><th>Email</th><th>CPF</th><th>Rua</th><th>bairro</th><th>Cidade</th><th>Estado</th><th>Cep</th><th>Senha</th><th>Data De nascimento</th></tr>";
    
        echo "<tr>";
        echo "<td>" . $user_data['nome_usuario'] . "</td>";
        echo "<td>" . $user_data['email_usuario'] . "</td>";
        echo "<td>" . $user_data['CPF'] . "</td>";
        echo "<td>" . $user_data['logradouro'] . "</td>";
        echo "<td>" . $user_data['bairro'] . "</td>";
        echo "<td>" . $user_data['Cidade'] . "</td>";
        echo "<td>" . $user_data['estado'] . "</td>";
        echo "<td>" . $user_data['cep'] . "</td>";
        echo "<td>" . $user_data['senha_usuario'] . "</td>";
        echo "<td>" . $user_data['data_de_nasc'] . "</td>";
        echo "<td><a href='editar.php". "'>Editar</a> | <a href='deletar.php?id=" . "'>Deletar</a></td>";
        echo "</tr>";
    
    echo "</table>";
}else{
    echo "Nenhum dado do usuário encontrado.";
}
}
?>







