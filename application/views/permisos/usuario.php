<?php
if (! function_exists('ts_section_label')) {
    function ts_section_label(string $slug): string
    {
        $slug = trim($slug);
        $slug = preg_replace('/^__+/', '', $slug);
        $slug = str_replace('.', ' · ', $slug);
        $slug = str_replace('_', ' ', $slug);
        return mb_strtoupper($slug, 'UTF-8');
    }
}


?>

<div class="p-3">
  <div class="d-flex align-items-center mb-2">
    <h6 class="mr-3 mb-0">
      <?php echo $this->lang->line('perm_title'); ?>
    </h6>

    <span class="text-muted">
      <?php echo $this->lang->line('perm_user_id'); ?>: <?php echo (int)$user_id; ?>
    </span>
  </div>

  <form id="permFormModal" method="post" action="#">

    <div class="form-row mb-2">
      <div class="col-auto">
        <label class="mb-1">
          <?php echo $this->lang->line('perm_module'); ?>
        </label>

        <select id="modSelector" class="form-control form-control-sm">
          <?php foreach ($modules as $m): ?>
            <?php $mval = $m['module']; ?>

            <?php
              $modKey = 'perm_module_' . str_replace(['.','-'], '_', $mval);
              $label = $this->lang->line($modKey) ?: mb_strtoupper(str_replace('_',' ', $mval), 'UTF-8');
            ?>

            <option value="<?php echo html_escape($mval); ?>"
              <?php echo $mval === $module ? 'selected' : ''; ?>>
              <?php echo html_escape($label); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col">
        <label class="mb-1">
          <?php echo $this->lang->line('perm_search'); ?>
        </label>

        <input type="text" id="filtroModal" class="form-control form-control-sm"
          placeholder="<?php echo $this->lang->line('perm_search_placeholder'); ?>">
      </div>
    </div>

    <?php if (! empty($module)): ?>
      <?php if ((int)($stats['total'] ?? 0) > 0): ?>
        <div class="alert alert-success py-2">
          <strong><?php echo $this->lang->line('perm_prev_config'); ?>:</strong>
          <span class="ml-2 badge badge-success"><?php echo html_escape($this->lang->line('perm_allow')); ?>: <?php echo (int)$stats['allow']; ?></span>
          <span class="ml-2 badge badge-danger"><?php echo html_escape($this->lang->line('perm_deny')); ?>: <?php echo (int)$stats['deny']; ?></span>
        </div>
      <?php else: ?>
        <div class="alert alert-info py-2">
          <?php echo $this->lang->line('perm_no_prev'); ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>


    <?php if (empty($secciones)): ?>
      <div class="alert alert-info">
        <?php echo $this->lang->line('perm_no_permissions'); ?>
      </div>
    <?php else: ?>

      <div id="permSectionsContainer">

        <?php foreach ($secciones as $section => $rows): ?>

          <?php
            $secKey = 'perm_section_' . str_replace(['.','-'], '_', $section);
            $secLbl = $this->lang->line($secKey) ?: ts_section_label($section);
            $secId  = 'sec_' . md5($section);
          ?>

          <div class="card mb-2 perm-section-card" data-section="<?php echo html_escape($section); ?>">

            <div class="card-header py-2 d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center">
                <span class="perm-drag-handle mr-2" title="<?php echo $this->lang->line('perm_drag_help'); ?>">
                  <i class="fas fa-grip-vertical"></i>
                </span>

                <button class="btn btn-link p-0 section-toggle collapsed"
                  type="button" data-toggle="collapse" data-target="#<?php echo $secId; ?>">
                  <i class="fas fa-chevron-right mr-1 section-chevron"></i>
                  <strong><?php echo html_escape($secLbl); ?></strong>
                </button>
              </div>

              <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-outline-success"
                  onclick="marcarFilaModal('<?php echo addslashes($section); ?>','allow')">
                  <?php echo $this->lang->line('perm_allow'); ?>
                </button>

                <button type="button" class="btn btn-outline-danger"
                  onclick="marcarFilaModal('<?php echo addslashes($section); ?>','deny')">
                  <?php echo $this->lang->line('perm_deny'); ?>
                </button>

                <button type="button" class="btn btn-outline-secondary"
                  onclick="marcarFilaModal('<?php echo addslashes($section); ?>','inherit')">
                  <?php echo $this->lang->line('perm_inherit'); ?>
                </button>
              </div>
            </div>

            <div id="<?php echo $secId; ?>" class="collapse">
              <div class="table-responsive">
                <table class="table table-sm mb-0 tabla-perms-modal">
                  <thead class="thead-light">
                    <tr>
                      <th style="width:40%"><?php echo $this->lang->line('perm_permission'); ?></th>
                      <th style="width:20%"><?php echo $this->lang->line('perm_action'); ?></th>
                      <th style="width:15%"><?php echo $this->lang->line('perm_sensitivity'); ?></th>
                      <th style="width:25%"><?php echo $this->lang->line('perm_effect'); ?></th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php foreach ($rows as $r): ?>

                      <?php
                        $key  = $r['key'];
                        $sens = (int)$r['is_sensitive'] === 1;
                        $act  = $r['action'];
                        $actKey = 'perm_action_' . str_replace(['.','-'], '_', $act);
                        $actLbl = $this->lang->line($actKey) ?: $act;
                        $rowModKey = 'perm_module_' . str_replace(['.','-'], '_', $r['module']);
                        $rowModLbl = $this->lang->line($rowModKey) ?: $r['module'];
                        $eff  = $r['effect'];

                        $keyEnc = rtrim(strtr(base64_encode($key), '+/', '-_'), '=');

                        $desc = $this->lang->line('perm_'.$key);
                        if (!$desc) $desc = $r['description'];
                      ?>

                      <tr data-section="<?php echo html_escape($section); ?>">

                        <td>
                          <div class="perm-cell">
                            <div class="perm-icon<?php echo $sens ? ' perm-icon-warn' : ''; ?>">
                              <i class="fas fa-check-circle"></i>
                            </div>

                            <div>
                              <div class="perm-title text-truncate-1"
                                title="<?php echo html_escape($desc); ?>">
                                <?php echo html_escape($desc); ?>
                              </div>

                              <div class="perm-meta mt-1">
                                <span class="badge badge-soft"><?php echo html_escape($rowModLbl); ?></span>
                                <span class="mx-1">›</span>
                                <span class="badge badge-soft"><?php echo html_escape($secLbl); ?></span>

                                <a href="#" class="ml-2 perm-key copy-key"
                                  data-key="<?php echo html_escape($key); ?>"
                                  data-toggle="tooltip"
                                  title="<?php echo $this->lang->line('perm_copy_key'); ?>">
                                  <i class="far fa-copy"></i>
                                  <span class="d-none d-sm-inline"><?php echo html_escape($key); ?></span>
                                </a>
                              </div>
                            </div>
                          </div>
                        </td>

                        <td>
                          <span class="badge badge-primary" title="<?php echo html_escape($act); ?>"><?php echo html_escape($actLbl); ?></span>
                        </td>

                        <td>
                          <?php if ($sens): ?>
                            <span class="badge badge-warning">
                              <?php echo $this->lang->line('perm_sensitive'); ?>
                            </span>
                          <?php else: ?>
                            <span class="text-muted small">–</span>
                          <?php endif; ?>
                        </td>

                        <td>
                          <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" name="eff_enc[<?php echo $keyEnc; ?>]"
                              value="allow" class="custom-control-input"
                              id="allow-<?php echo md5($key); ?>"
                              <?php echo $eff === 'allow' ? 'checked' : ''; ?>>
                            <label class="custom-control-label"
                              for="allow-<?php echo md5($key); ?>">
                              <?php echo $this->lang->line('perm_allow'); ?>
                            </label>
                          </div>

                          <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" name="eff_enc[<?php echo $keyEnc; ?>]"
                              value="deny" class="custom-control-input"
                              id="deny-<?php echo md5($key); ?>"
                              <?php echo $eff === 'deny' ? 'checked' : ''; ?>>
                            <label class="custom-control-label"
                              for="deny-<?php echo md5($key); ?>">
                              <?php echo $this->lang->line('perm_deny'); ?>
                            </label>
                          </div>

                          <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" name="eff_enc[<?php echo $keyEnc; ?>]"
                              value="inherit" class="custom-control-input"
                              id="inh-<?php echo md5($key); ?>"
                              <?php echo is_null($eff) ? 'checked' : ''; ?>>
                            <label class="custom-control-label"
                              for="inh-<?php echo md5($key); ?>">
                              <?php echo $this->lang->line('perm_inherit'); ?>
                            </label>
                          </div>
                        </td>

                      </tr>

                    <?php endforeach; ?>
                  </tbody>

                </table>
              </div>
            </div>

          </div>

        <?php endforeach; ?>

      </div>

    <?php endif; ?>

    <div class="perm-save-bar d-flex justify-content-end mt-3">
      <button type="button" id="btnGuardarPermisos" class="btn btn-primary">
        <?php echo $this->lang->line('perm_save_changes'); ?>
      </button>
    </div>

    <input type="hidden" name="user_id" value="<?php echo (int)$user_id; ?>">
    <input type="hidden" name="module" value="<?php echo html_escape($module); ?>">
  </form>
</div>

<!-- SortableJS para reordenar secciones -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
function formatModLabel(slug) {
  return (slug || '').replace(/_/g, ' ').toUpperCase();
}

// Delegado: copiar clave
$(document).off('click', '.copy-key').on('click', '.copy-key', function() {
  var key = $(this).data('key') || '';
  if (!key) return;
  var ta = document.createElement('textarea');
  ta.value = key;
  document.body.appendChild(ta);
  ta.select();
  document.execCommand('copy');
  document.body.removeChild(ta);

  if (window.Swal) {
    Swal.fire({
      toast: true,
      position: 'top-end',
      timer: 1200,
      showConfirmButton: false,
      icon: 'success',
      title: <?php echo json_encode($this->lang->line('perm_key_copied'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
    });
  } else if ($.fn.tooltip) {
    $(this).attr('data-original-title', <?php echo json_encode($this->lang->line('perm_copied'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>).tooltip('show');
    setTimeout(() => $(this).tooltip('hide').attr('data-original-title', <?php echo json_encode($this->lang->line('perm_copy_key'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>), 900);
  }
});

// Filtro en modal
document.getElementById('filtroModal')?.addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('#modalPermisos table.tabla-perms-modal tbody tr').forEach(tr => {
    const key = (tr.getAttribute('data-key') || '').toLowerCase();
    const sec = (tr.getAttribute('data-section') || '').toLowerCase();
    tr.style.display = (key.includes(q) || sec.includes(q)) ? '' : 'none';
  });
});

// Marcar toda la sección
function marcarFilaModal(section, effect) {
  document.querySelectorAll('#modalPermisos tr[data-section="' + section + '"]').forEach(tr => {
    const radio = tr.querySelector('input[type="radio"][value="' + effect + '"]');
    if (radio) radio.checked = true;
  });
}
// Cambiar de módulo = recargar el cuerpo del modal
(function() {
  var baseUrl = window.BASE_URL || '<?php echo base_url(); ?>';
  var userId = <?php echo (int) $user_id; ?>;

  $('#modSelector').on('change', function() {
    var mod = $(this).val() || '';
    var modLabel = $(this).find(':selected').text().trim() || formatModLabel(mod);
    var url = baseUrl + 'permisos/usuario/' + userId + '?module=' + encodeURIComponent(mod) + '&partial=1';
    $('#modalPermisos .modal-body').load(url, function() {
      // Actualiza el título del modal
      $('#modalPermisos .modal-title')
        .text(<?php echo json_encode($this->lang->line('perm_modal_title'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + userId + ' · ' + modLabel);

      // Re-inicializa tooltips si usas Bootstrap tooltip
      if ($.fn.tooltip) {
        $('#modalPermisos [data-toggle="tooltip"]').tooltip({
          container: '#modalPermisos'
        });
      }
    });
  });

  // Inicializa tooltips al cargar este parcial
  if ($.fn.tooltip) {
    $('#modalPermisos [data-toggle="tooltip"]').tooltip({
      container: '#modalPermisos'
    });
  }
})();

// Inicializar SortableJS para reordenar secciones
(function() {
  var container = document.getElementById('permSectionsContainer');
  if (container && window.Sortable) {
    Sortable.create(container, {
      handle: '.perm-drag-handle',
      animation: 150
    });
  }
})();

// Guardar permisos
$(document).off('click', '#btnGuardarPermisos').on('click', '#btnGuardarPermisos', function() {
  const $btn = $(this);
  const $form = $('#permFormModal');

  // 1️⃣ Antes de guardar, detectar qué secciones están abiertas (tienen .collapse.show)
  const openSections = [];
  $('#permSectionsContainer .perm-section-card').each(function() {
    const $card = $(this);
    const $collapse = $card.find('.collapse'); // div con la tabla
    if ($collapse.hasClass('show')) {
      const sectionSlug = $card.data('section'); // ej. expediente.generales
      if (sectionSlug) {
        openSections.push(sectionSlug);
      }
    }
  });

  $btn.prop('disabled', true).text(<?php echo json_encode($this->lang->line('perm_saving'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);

  $.ajax({
    url: (window.BASE_URL || '<?php echo base_url(); ?>') + 'permisos/guardar',
    type: 'post',
    dataType: 'json',
    data: $form.serialize(), // user_id, module, eff[key]=allow|deny|inherit
    beforeSend: function() {
      $('.loader').css('display', 'block');
    },
    success: function(res) {
      $('.loader').fadeOut();
      if (!res || res.ok !== true) {
        Swal.fire(<?php echo json_encode($this->lang->line('perm_attention'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, (res && res.msg) ? res.msg : <?php echo json_encode($this->lang->line('perm_error_saving'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'warning');
        return;
      }
      Swal.fire(<?php echo json_encode($this->lang->line('perm_done'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, res.msg || <?php echo json_encode($this->lang->line('perm_saved_ok'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'success');

      // 2️⃣ Recarga el mismo parcial para reflejar cambios
      const userId = <?php echo (int) $user_id ?>;
      const mod = '<?php echo rawurlencode($module ?: "") ?>';
      const url = (window.BASE_URL || '<?php echo base_url(); ?>') +
        'permisos/usuario/' + userId + '?module=' + mod + '&partial=1';

      $('#modalPermisos .modal-body').load(url, function() {
        // 3️⃣ Re-inicializa tooltips
        if ($.fn.tooltip) {
          $('#modalPermisos [data-toggle="tooltip"]').tooltip({
            container: '#modalPermisos'
          });
        }

        // 4️⃣ Restaurar secciones abiertas
        openSections.forEach(function(sectionSlug) {
          const $card = $('#permSectionsContainer .perm-section-card[data-section="' + sectionSlug +
            '"]');
          if ($card.length) {
            const $collapse = $card.find('.collapse');
            const $btnToggle = $card.find('.section-toggle');

            // Abrir el collapse y actualizar el botón (chevron)
            $collapse.collapse('show');
            $btnToggle.removeClass('collapsed'); // para que el chevron se muestre "abierto"
          }
        });
      });
    },
    error: function() {
      $('.loader').fadeOut();
      Swal.fire(<?php echo json_encode($this->lang->line('perm_error_title'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, <?php echo json_encode($this->lang->line('perm_save_error'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
    },
    complete: function() {
      $btn.prop('disabled', false).text(<?php echo json_encode($this->lang->line('perm_save_changes'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
    }
  });
});
</script>

<style>
.perm-cell {
  display: flex;
  align-items: flex-start;
}

.perm-icon {
  width: 34px;
  height: 34px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: .6rem;
  background: #f5f6f8;
}

.perm-icon-warn {
  background: #fff8e1;
}

/* título del permiso */
.perm-title {
  font-weight: 600;
  line-height: 1.1;
}

.perm-meta {
  font-size: 12px;
  color: #6c757d;
}

.perm-key {
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
}

.badge-soft {
  background: #f8f9fa;
  border: 1px solid #e9ecef;
  font-weight: 500;
}

.text-truncate-1 {
  display: block;
  max-width: 380px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

@media (max-width: 992px) {
  .text-truncate-1 {
    max-width: 220px;
  }
}

/* Handle para arrastrar secciones */
.perm-drag-handle {
  cursor: grab;
  color: #999;
}

.perm-drag-handle:hover {
  color: #666;
}

/* Chevron indicador de abrir/cerrar sección */
.section-toggle {
  display: inline-flex;
  align-items: center;
}

.section-chevron {
  transition: transform 0.2s ease;
}

/* Bootstrap pone .collapsed cuando está cerrado */
.section-toggle.collapsed .section-chevron {
  transform: rotate(0deg);
  /* ▶ */
}

.section-toggle:not(.collapsed) .section-chevron {
  transform: rotate(90deg);
  /* ▼ */
}

/* Barra de guardado pegada al fondo del modal-body */
.perm-save-bar {
  position: sticky;
  bottom: 0;
  background: #ffffff;
  padding-top: 0.5rem;
  padding-bottom: 0.5rem;
  border-top: 1px solid #e9ecef;
  z-index: 5;
}
</style>