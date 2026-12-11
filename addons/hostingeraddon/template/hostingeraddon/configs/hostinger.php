<?php

/**
 * Hostinger Direct SSH configuration template & plugin installer/auth modal.
 *
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Addons\HostingerAddon\Models\HostingerStorage;

defined('ABSPATH') || die('');

/**
 * Variables
 *
 * @var \GambWPMigrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \GambWPMigrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 * @var HostingerStorage $storage
 */
$storage          = $tplData['storage'];
$pluginSlug       = (string) ($tplData['pluginSlug'] ?? 'hostinger');
$supportedPlugins = (array) ($tplData['supportedPlugins'] ?? []);
$pluginStatus     = (array) ($tplData['pluginStatus'] ?? []);
$hasApiToken      = !empty($tplData['hasApiToken']);
$server           = (string) ($tplData['server'] ?? '');
$port             = (int) ($tplData['port'] ?? HostingerStorage::DEFAULT_SSH_PORT);
$username         = (string) ($tplData['username'] ?? '');
$password         = (string) ($tplData['password'] ?? '');
$privateKey       = (string) ($tplData['privateKey'] ?? '');
$privateKeyPwd    = (string) ($tplData['privateKeyPwd'] ?? '');
$storageFolder    = (string) ($tplData['storageFolder'] ?? '');
$maxPackages      = (int) ($tplData['maxPackages'] ?? 10);
$timeout          = (int) ($tplData['timeout'] ?? 15);

$tplMng->render('admin_pages/storages/parts/provider_head');
?>
<tr>
    <td class="dpro-sub-title" colspan="2"><b><?php esc_html_e('Plugin Hostinger Compartilhado', 'gamb-wp-migrator'); ?></b></td>
</tr>
<tr>
    <th scope="row">
        <label for="hostinger_plugin_slug"><?php esc_html_e('Plugin Hostinger', 'gamb-wp-migrator'); ?></label>
    </th>
    <td>
        <select id="hostinger_plugin_slug" name="hostinger_plugin_slug" style="min-width:340px">
            <?php foreach ($supportedPlugins as $slug => $meta) : ?>
                <option value="<?php echo esc_attr($slug); ?>" <?php selected($pluginSlug, $slug); ?>>
                    <?php echo esc_html($meta['label']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input
            type="hidden"
            id="hostinger_auth_verified"
            name="hostinger_auth_verified"
            value="<?php echo !empty($pluginStatus['authenticated']) ? '1' : '0'; ?>"
        />

        <div id="gamb-hostinger-status-box" style="margin-top:10px; padding:12px; border:1px solid #dcdcde; border-radius:4px; background:#f8f9fa; max-width:660px;">
            <div id="gamb-hostinger-status-text" style="margin-bottom:8px;">
                <?php if (empty($pluginStatus['installed'])) : ?>
                    <span style="color:#b32d2e; font-weight:600;">
                        <i class="fas fa-exclamation-triangle"></i>
                        <?php esc_html_e('Dependência ausente: o plugin Hostinger selecionado não está instalado neste WordPress.', 'gamb-wp-migrator'); ?>
                    </span>
                <?php elseif (empty($pluginStatus['active'])) : ?>
                    <span style="color:#996800; font-weight:600;">
                        <i class="fas fa-plug"></i>
                        <?php esc_html_e('O plugin Hostinger está instalado, mas ainda não está ativo.', 'gamb-wp-migrator'); ?>
                    </span>
                <?php elseif (empty($pluginStatus['authenticated'])) : ?>
                    <span style="color:#996800; font-weight:600;">
                        <i class="fas fa-user-lock"></i>
                        <?php esc_html_e('Plugin Hostinger ativo. Aguardando validação da autenticação Hostinger.', 'gamb-wp-migrator'); ?>
                    </span>
                <?php else : ?>
                    <span style="color:#007017; font-weight:600;">
                        <i class="fas fa-check-circle"></i>
                        <?php echo esc_html((string) ($pluginStatus['auth_details'] ?? __('Plugin Hostinger instalado, ativo e autenticado.', 'gamb-wp-migrator'))); ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="horizontal-input-row" style="gap:8px; flex-wrap:wrap;">
                <button
                    type="button"
                    id="gamb-hostinger-action-btn"
                    class="button primary small"
                >
                    <i class="fas fa-plug"></i>
                    <?php
                    if (empty($pluginStatus['installed'])) {
                        esc_html_e('Instalar Plugin Hostinger', 'gamb-wp-migrator');
                    } elseif (empty($pluginStatus['active'])) {
                        esc_html_e('Ativar e Autenticar Plugin Hostinger', 'gamb-wp-migrator');
                    } elseif (empty($pluginStatus['authenticated'])) {
                        esc_html_e('Autenticar no Plugin Hostinger', 'gamb-wp-migrator');
                    } else {
                        esc_html_e('Revalidar Conexão Hostinger', 'gamb-wp-migrator');
                    }
                    ?>
                </button>
                <button
                    type="button"
                    id="gamb-hostinger-refresh-status-btn"
                    class="button secondary hollow small"
                >
                    <i class="fas fa-sync-alt"></i> <?php esc_html_e('Atualizar Status', 'gamb-wp-migrator'); ?>
                </button>
            </div>
        </div>
    </td>
</tr>
<tr>
    <th scope="row">
        <label for="hostinger_api_token"><?php esc_html_e('Hostinger API Token (opcional)', 'gamb-wp-migrator'); ?></label>
    </th>
    <td>
        <div class="horizontal-input-row">
            <input
                id="hostinger_api_token"
                name="hostinger_api_token"
                type="password"
                class="dup-empty-field-on-submit"
                style="width:100%; max-width:420px"
                autocomplete="off"
                value=""
                placeholder="<?php echo esc_attr($hasApiToken ? str_repeat('*', 24) : __('Cole o token da API do hPanel caso queira validar externamente', 'gamb-wp-migrator')); ?>"
            />
            <button
                type="button"
                id="gamb-hostinger-validate-token-btn"
                class="button secondary hollow small"
            >
                <i class="fas fa-shield-alt"></i> <?php esc_html_e('Validar Autenticação', 'gamb-wp-migrator'); ?>
            </button>
        </div>
        <p class="description">
            <?php esc_html_e('Se o plugin Hostinger não possuir sessão vinculada automaticamente (ex.: ambiente local), informe um API Token da Hostinger para validar e compartilhar a autenticação.', 'gamb-wp-migrator'); ?>
        </p>
    </td>
</tr>

<tr>
    <td class="dpro-sub-title" colspan="2"><b><?php esc_html_e('Credenciais SSH Diretas (Hostinger)', 'gamb-wp-migrator'); ?></b></td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_server"><?php esc_html_e('Host / IP SSH', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <div class="horizontal-input-row">
            <input
                id="hostinger_server"
                class="dup-empty-field-on-submit"
                name="hostinger_server"
                data-parsley-errors-container="#hostinger_server_error_container"
                data-parsley-required="true"
                type="text"
                autocomplete="off"
                placeholder="ex.: 185.x.x.x ou srv123.hstgr.cloud"
                value="<?php echo esc_attr($server); ?>"
            />
            <label for="hostinger_port"><?php esc_html_e('Porta SSH', 'gamb-wp-migrator'); ?></label>
            <input
                name="hostinger_port"
                id="hostinger_port"
                data-parsley-errors-container="#hostinger_server_error_container"
                data-parsley-required="true"
                data-parsley-type="number"
                data-parsley-range="[1, 65535]"
                type="number"
                min="1"
                max="65535"
                style="width:85px"
                value="<?php echo (int) $port; ?>"
            />
        </div>
        <p class="description"><?php esc_html_e('A Hostinger utiliza a porta SSH 65002 por padrão.', 'gamb-wp-migrator'); ?></p>
        <div id="hostinger_server_error_container" class="gamb-wp-migrator-error-container"></div>
    </td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_username"><?php esc_html_e('Usuário SSH', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="hostinger_username"
            class="dup-empty-field-on-submit"
            name="hostinger_username"
            type="text"
            autocomplete="off"
            placeholder="ex.: u123456789"
            value="<?php echo esc_attr($username); ?>"
            data-parsley-errors-container="#hostinger_username_error_container"
            data-parsley-required="true"
        />
        <div id="hostinger_username_error_container" class="gamb-wp-migrator-error-container"></div>
    </td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_password"><?php esc_html_e('Senha SSH', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="hostinger_password"
            class="dup-empty-field-on-submit"
            name="hostinger_password"
            type="password"
            placeholder="<?php echo esc_attr(str_repeat('*', strlen($password))); ?>"
            autocomplete="off"
            value=""
        />
    </td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_password2"><?php esc_html_e('Confirmar Senha SSH', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="hostinger_password2"
            class="dup-empty-field-on-submit"
            name="hostinger_password2"
            type="password"
            placeholder="<?php echo esc_attr(str_repeat('*', strlen($password))); ?>"
            autocomplete="off"
            value=""
            data-parsley-errors-container="#hostinger_password2_error_container"
            data-parsley-trigger="change"
            data-parsley-equalto="#hostinger_password"
            data-parsley-equalto-message="<?php esc_attr_e('As senhas SSH não coincidem.', 'gamb-wp-migrator'); ?>"
        />
        <div id="hostinger_password2_error_container" class="gamb-wp-migrator-error-container"></div>
    </td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_private_key_file"><?php esc_html_e('Chave Privada SSH (opcional)', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="hostinger_private_key_file"
            class="dup-empty-field-on-submit"
            name="hostinger_private_key_file"
            onchange="GambWPMigratorReadHostingerKey(this);"
            type="file"
            accept=".ppk,.pem,.key"
            value=""
        />
        <input type="hidden" name="hostinger_private_key" id="hostinger_private_key" value="<?php echo esc_attr($privateKey); ?>" />
    </td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_private_key_password"><?php esc_html_e('Senha da Chave Privada', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="hostinger_private_key_password"
            class="dup-empty-field-on-submit"
            name="hostinger_private_key_password"
            type="password"
            placeholder="<?php echo esc_attr(str_repeat('*', strlen($privateKeyPwd))); ?>"
            autocomplete="off"
            value=""
        />
    </td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_private_key_password2"><?php esc_html_e('Confirmar Senha da Chave', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="hostinger_private_key_password2"
            class="dup-empty-field-on-submit"
            name="hostinger_private_key_password2"
            type="password"
            placeholder="<?php echo esc_attr(str_repeat('*', strlen($privateKeyPwd))); ?>"
            autocomplete="off"
            value=""
            data-parsley-errors-container="#hostinger_private_key_password2_error_container"
            data-parsley-trigger="change"
            data-parsley-equalto="#hostinger_private_key_password"
            data-parsley-equalto-message="<?php esc_attr_e('As senhas da chave não coincidem.', 'gamb-wp-migrator'); ?>"
        />
        <div id="hostinger_private_key_password2_error_container" class="gamb-wp-migrator-error-container"></div>
    </td>
</tr>
<tr>
    <td class="dpro-sub-title" colspan="2"><b><?php esc_html_e('Configurações de Armazenamento', 'gamb-wp-migrator'); ?></b></td>
</tr>
<tr>
    <th scope="row"><label for="_hostinger_storage_folder"><?php esc_html_e('Pasta Remota', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="_hostinger_storage_folder"
            name="_hostinger_storage_folder"
            type="text"
            style="width:100%; max-width:460px"
            placeholder="/home/u123456789/backups"
            value="<?php echo esc_attr($storageFolder); ?>"
        />
        <p class="description">
            <?php esc_html_e('Caminho absoluto na hospedagem Hostinger onde os backups serão gravados.', 'gamb-wp-migrator'); ?>
        </p>
    </td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_max_files"><?php esc_html_e('Max Backups', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <div class="horizontal-input-row">
            <input
                id="hostinger_max_files"
                name="hostinger_max_files"
                data-parsley-errors-container="#hostinger_max_files_error_container"
                type="number"
                min="0"
                value="<?php echo (int) $maxPackages; ?>"
            />
            <label for="hostinger_max_files"><?php esc_html_e('Number of Backups to keep in folder.', 'gamb-wp-migrator'); ?></label>
        </div>
        <?php $tplMng->render('admin_pages/storages/parts/max_backups_description'); ?>
        <div id="hostinger_max_files_error_container" class="gamb-wp-migrator-error-container"></div>
    </td>
</tr>
<tr>
    <th scope="row"><label for="hostinger_timeout"><?php esc_html_e('Timeout', 'gamb-wp-migrator'); ?></label></th>
    <td>
        <div class="horizontal-input-row">
            <input
                id="hostinger_timeout"
                name="hostinger_timeout_in_secs"
                data-parsley-errors-container="#hostinger_timeout_error_container"
                type="number"
                min="10"
                value="<?php echo (int) $timeout; ?>"
            />
            <label for="hostinger_timeout"><?php esc_html_e('seconds', 'gamb-wp-migrator'); ?></label>
        </div>
        <div id="hostinger_timeout_error_container" class="gamb-wp-migrator-error-container"></div>
    </td>
</tr>
<?php $tplMng->render('admin_pages/storages/parts/provider_foot'); ?>

<div id="gamb-hostinger-modal-backdrop" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:100100; align-items:center; justify-content:center;">
    <div style="background:#fff; width:92%; max-width:960px; height:86vh; border-radius:6px; display:flex; flex-direction:column; overflow:hidden; box-shadow:0 12px 36px rgba(0,0,0,0.35);">
        <div style="padding:12px 16px; border-bottom:1px solid #dcdcde; display:flex; align-items:center; justify-content:space-between; background:#f6f7f7;">
            <div>
                <strong id="gamb-hostinger-modal-title"><?php esc_html_e('Instalador e Autenticação Hostinger', 'gamb-wp-migrator'); ?></strong>
                <div id="gamb-hostinger-modal-subtitle" style="font-size:12px; color:#50575e;"></div>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                <button type="button" id="gamb-hostinger-modal-check-btn" class="button secondary small">
                    <i class="fas fa-check"></i> <?php esc_html_e('Validar e Voltar para Storage', 'gamb-wp-migrator'); ?>
                </button>
                <button type="button" id="gamb-hostinger-modal-close-btn" class="button secondary hollow small">
                    <?php esc_html_e('Fechar', 'gamb-wp-migrator'); ?>
                </button>
            </div>
        </div>
        <div id="gamb-hostinger-modal-banner" style="padding:10px 16px; background:#fff8e5; border-bottom:1px solid #f0e1b0; font-size:13px;"></div>
        <iframe
            id="gamb-hostinger-modal-iframe"
            src="about:blank"
            style="flex:1; width:100%; border:0; background:#fff;"
        ></iframe>
    </div>
</div>

<script>
    jQuery(document).ready(function ($) {
        var hostingerStatus = <?php echo wp_json_encode($pluginStatus); ?>;
        var hostingerPollTimer = null;
        var $modalBackdrop = $('#gamb-hostinger-modal-backdrop').appendTo('body');

        GambWPMigratorReadHostingerKey = function (fileObj) {
            if (!fileObj.files || !fileObj.files[0]) {
                return;
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#hostinger_private_key').val(e.target.result);
            };
            reader.readAsText(fileObj.files[0]);
        };

        function stopPolling() {
            if (hostingerPollTimer !== null) {
                clearInterval(hostingerPollTimer);
                hostingerPollTimer = null;
            }
        }

        function renderHostingerStatus(status) {
            hostingerStatus = status || {};
            $('#hostinger_auth_verified').val(hostingerStatus.authenticated ? '1' : '0');

            var $statusText = $('#gamb-hostinger-status-text');
            var $actionBtn  = $('#gamb-hostinger-action-btn');

            if (!hostingerStatus.installed) {
                $statusText.html(
                    '<span style="color:#b32d2e; font-weight:600;">' +
                    '<i class="fas fa-exclamation-triangle"></i> ' +
                    '<?php echo esc_js(__('Dependência ausente: o plugin Hostinger selecionado não está instalado neste WordPress.', 'gamb-wp-migrator')); ?>' +
                    '</span>'
                );
                $actionBtn.html('<i class="fas fa-download"></i> <?php echo esc_js(__('Instalar Plugin Hostinger', 'gamb-wp-migrator')); ?>');
            } else if (!hostingerStatus.active) {
                $statusText.html(
                    '<span style="color:#996800; font-weight:600;">' +
                    '<i class="fas fa-plug"></i> ' +
                    '<?php echo esc_js(__('O plugin Hostinger está instalado, mas ainda não está ativo.', 'gamb-wp-migrator')); ?>' +
                    '</span>'
                );
                $actionBtn.html('<i class="fas fa-power-off"></i> <?php echo esc_js(__('Ativar e Autenticar Plugin Hostinger', 'gamb-wp-migrator')); ?>');
            } else if (!hostingerStatus.authenticated) {
                $statusText.html(
                    '<span style="color:#996800; font-weight:600;">' +
                    '<i class="fas fa-user-lock"></i> ' +
                    '<?php echo esc_js(__('Plugin Hostinger ativo. Aguardando validação da autenticação Hostinger.', 'gamb-wp-migrator')); ?>' +
                    '</span>'
                );
                $actionBtn.html('<i class="fas fa-key"></i> <?php echo esc_js(__('Autenticar no Plugin Hostinger', 'gamb-wp-migrator')); ?>');
            } else {
                $statusText.html(
                    '<span style="color:#007017; font-weight:600;">' +
                    '<i class="fas fa-check-circle"></i> ' +
                    $('<div/>').text(hostingerStatus.auth_details || '<?php echo esc_js(__('Plugin Hostinger instalado, ativo e autenticado.', 'gamb-wp-migrator')); ?>').html() +
                    '</span>'
                );
                $actionBtn.html('<i class="fas fa-sync-alt"></i> <?php echo esc_js(__('Revalidar Conexão Hostinger', 'gamb-wp-migrator')); ?>');
            }
        }

        function fetchPluginStatus(onDone) {
            $.post(
                ajaxurl,
                {
                    action: 'gamb-wp-migrator_pro_hostinger_plugin_status',
                    nonce: '<?php echo esc_js(wp_create_nonce('gamb-wp-migrator_pro_hostinger_plugin_status')); ?>',
                    plugin_slug: $('#hostinger_plugin_slug').val()
                }
            ).done(function (resp) {
                if (resp && resp.success && resp.data) {
                    renderHostingerStatus(resp.data);
                    if (typeof onDone === 'function') {
                        onDone(resp.data);
                    }
                }
            });
        }

        function closeHostingerModal(shouldFocusSsh) {
            stopPolling();
            $modalBackdrop.hide();
            $('#gamb-hostinger-modal-iframe').attr('src', 'about:blank');
            if (shouldFocusSsh) {
                $('#hostinger_server').focus();
            }
        }

        function startAuthPolling() {
            stopPolling();
            hostingerPollTimer = setInterval(function () {
                fetchPluginStatus(function (status) {
                    if (status.installed && status.active && status.authenticated) {
                        $('#gamb-hostinger-modal-banner')
                            .css('background', '#edfaef')
                            .text('<?php echo esc_js(__('Autenticação Hostinger validada! Retornando para a tela de Storage...', 'gamb-wp-migrator')); ?>');
                        setTimeout(function () {
                            closeHostingerModal(true);
                            DupPro.addAdminMessage('<?php echo esc_js(__('Plugin Hostinger validado. Preencha os dados SSH e clique em Save Provider.', 'gamb-wp-migrator')); ?>', 'notice');
                        }, 700);
                    }
                });
            }, 3000);
        }

        function openHostingerModalFlow(status) {
            $modalBackdrop.css('display', 'flex');
            var $banner = $('#gamb-hostinger-modal-banner');
            var $iframe = $('#gamb-hostinger-modal-iframe');

            if (!status.installed || !status.active) {
                $('#gamb-hostinger-modal-subtitle').text('<?php echo esc_js(__('Etapa 1/2: Instalação e ativação automática do plugin Hostinger', 'gamb-wp-migrator')); ?>');
                $banner
                    .css('background', '#fff8e5')
                    .text('<?php echo esc_js(__('Direcionando para o instalador e executando instalação/ativação do plugin Hostinger...', 'gamb-wp-migrator')); ?>');
                $iframe.attr('src', status.installer_modal_url || status.installer_search_url || 'about:blank');

                $.post(
                    ajaxurl,
                    {
                        action: 'gamb-wp-migrator_pro_hostinger_install_plugin',
                        nonce: '<?php echo esc_js(wp_create_nonce('gamb-wp-migrator_pro_hostinger_install_plugin')); ?>',
                        plugin_slug: $('#hostinger_plugin_slug').val()
                    }
                ).done(function (resp) {
                    if (resp && resp.success && resp.data) {
                        renderHostingerStatus(resp.data);
                        if (resp.data.authenticated) {
                            $banner
                                .css('background', '#edfaef')
                                .text('<?php echo esc_js(__('Plugin instalado, ativo e autenticado! Retornando para a tela de Storage...', 'gamb-wp-migrator')); ?>');
                            setTimeout(function () {
                                closeHostingerModal(true);
                            }, 700);
                            return;
                        }
                        $('#gamb-hostinger-modal-subtitle').text('<?php echo esc_js(__('Etapa 2/2: Conclua a autenticação na tela do plugin Hostinger', 'gamb-wp-migrator')); ?>');
                        $banner
                            .css('background', '#e7f5fe')
                            .text('<?php echo esc_js(__('Plugin instalado e ativo! Conclua a conexão/autenticação Hostinger abaixo; estamos aguardando a validação para voltar ao Storage.', 'gamb-wp-migrator')); ?>');
                        $iframe.attr('src', resp.data.plugin_admin_url || 'about:blank');
                        startAuthPolling();
                    } else {
                        var msg = (resp && resp.data && resp.data.message)
                            ? resp.data.message
                            : '<?php echo esc_js(__('Use o instalador exibido abaixo para instalar/ativar o plugin e clique em Validar e Voltar para Storage.', 'gamb-wp-migrator')); ?>';
                        $banner.css('background', '#fcf0f1').text(msg);
                        startAuthPolling();
                    }
                }).fail(function () {
                    $banner.css('background', '#fcf0f1').text('<?php echo esc_js(__('Conclua a instalação no instalador abaixo e aguarde a verificação.', 'gamb-wp-migrator')); ?>');
                    startAuthPolling();
                });
            } else {
                $('#gamb-hostinger-modal-subtitle').text('<?php echo esc_js(__('Etapa 2/2: Autenticação do plugin Hostinger', 'gamb-wp-migrator')); ?>');
                $banner
                    .css('background', '#e7f5fe')
                    .text('<?php echo esc_js(__('Conclua a autenticação na tela do plugin Hostinger abaixo. Aguardando validação para retornar à tela de Storage...', 'gamb-wp-migrator')); ?>');
                $iframe.attr('src', status.plugin_admin_url || 'about:blank');
                startAuthPolling();
            }
        }

        $('#hostinger_plugin_slug').on('change', function () {
            fetchPluginStatus();
        });

        $('#gamb-hostinger-refresh-status-btn').on('click', function () {
            fetchPluginStatus();
        });

        $('#gamb-hostinger-action-btn').on('click', function () {
            fetchPluginStatus(function (status) {
                openHostingerModalFlow(status);
            });
        });

        $('#gamb-hostinger-modal-close-btn').on('click', function () {
            closeHostingerModal(false);
        });

        $('#gamb-hostinger-modal-check-btn').on('click', function () {
            $.post(
                ajaxurl,
                {
                    action: 'gamb-wp-migrator_pro_hostinger_validate_auth',
                    nonce: '<?php echo esc_js(wp_create_nonce('gamb-wp-migrator_pro_hostinger_validate_auth')); ?>',
                    plugin_slug: $('#hostinger_plugin_slug').val(),
                    api_token: $.trim($('#hostinger_api_token').val())
                }
            ).done(function (resp) {
                if (resp && resp.success && resp.data) {
                    renderHostingerStatus(resp.data);
                    closeHostingerModal(true);
                    DupPro.addAdminMessage('<?php echo esc_js(__('Autenticação Hostinger validada! Salve o provedor para disponibilizar esta opção.', 'gamb-wp-migrator')); ?>', 'notice');
                } else {
                    if (resp && resp.data && resp.data.status) {
                        renderHostingerStatus(resp.data.status);
                    }
                    var msg = (resp && resp.data && resp.data.message)
                        ? resp.data.message
                        : '<?php echo esc_js(__('Autenticação Hostinger ainda não validada.', 'gamb-wp-migrator')); ?>';
                    $('#gamb-hostinger-modal-banner').css('background', '#fcf0f1').text(msg);
                }
            });
        });

        $('#gamb-hostinger-validate-token-btn').on('click', function () {
            $.post(
                ajaxurl,
                {
                    action: 'gamb-wp-migrator_pro_hostinger_validate_auth',
                    nonce: '<?php echo esc_js(wp_create_nonce('gamb-wp-migrator_pro_hostinger_validate_auth')); ?>',
                    plugin_slug: $('#hostinger_plugin_slug').val(),
                    api_token: $.trim($('#hostinger_api_token').val())
                }
            ).done(function (resp) {
                if (resp && resp.success && resp.data) {
                    renderHostingerStatus(resp.data);
                    DupPro.addAdminMessage('<?php echo esc_js(__('Autenticação Hostinger validada com sucesso.', 'gamb-wp-migrator')); ?>', 'notice');
                } else {
                    if (resp && resp.data && resp.data.status) {
                        renderHostingerStatus(resp.data.status);
                    }
                    var msg = (resp && resp.data && resp.data.message)
                        ? resp.data.message
                        : '<?php echo esc_js(__('Não foi possível validar a autenticação Hostinger.', 'gamb-wp-migrator')); ?>';
                    DupPro.addAdminMessage(msg, 'error');
                }
            });
        });
    });
</script>
