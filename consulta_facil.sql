SELECT
    T_banco.nome AS nome_banco,
    T_convenio.verba,
    MIN(T_contrato.data_inclusao) AS data_inclusao_mais_antiga,
    MAX(T_contrato.data_inclusao) AS data_inclusao_mais_nova,
    SUM(T_contrato.valor) AS soma_total_contratos
FROM
    Tb_contrato AS T_contrato
INNER JOIN
    Tb_convenio_servico AS T_convenio_servico
ON
    T_contrato.convenio_servico = T_convenio_servico.codigo
INNER JOIN
    Tb_convenio AS T_convenio
ON
    T_convenio_servico.convenio = T_convenio.codigo
INNER JOIN
    Tb_banco AS T_banco
ON
    T_convenio.banco = T_banco.codigo
GROUP BY
    T_banco.nome,
    T_convenio.verba
ORDER BY
    T_banco.nome,
    T_convenio.verba;