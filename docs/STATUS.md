# Estado do projeto

Atualizado em 2026-12-10.

- Objetivo: identidade Gamb WP Migrator, correção do instalador e suporte completo a cadastros de armazenamento (Local, FTP/SFTP, Google Drive OAuth direto e Hostinger Direto SSH).
- Condutor: Codex, sem delegacao ou API paga.
- Identificadores: GambWPMigrator, GAMB_WP_MIGRATOR, gamb_wp_migrator e gamb-wp-migrator.
- GitHub: https://github.com/gamberine/gamb-wp-migrator. Branch principal: `main`.
- Tags numericas, commits e pacotes historicos preservados. Esses pacotes contem o codigo original de sua versao.
- Validacao local: 2152 arquivos PHP e 147 scripts JavaScript sem erros de sintaxe; 65 verificacoes em `tests/run.php` aprovadas; expansao do template `installer.tpl` e `git diff --check` aprovados.
- Compatibilidade: nao existe migracao automatica das tabelas, opcoes, caminhos ou configuracoes anteriores. Nenhuma instalacao WordPress ou banco foi alterado.
- Release preparada: 5.3.0, com publicacao autorizada pelo usuario.
- Pacote atual: dist/gamb-wp-migrator-5.3.0.zip, gerado localmente; nao substitui os downloads historicos.
- Proximo passo: homologar instalacao, backup, conectores de armazenamento (Local, FTP/SFTP, Google Drive OAuth direto e Hostinger Direto SSH) e recuperacao em WordPress isolado antes do uso operacional.
