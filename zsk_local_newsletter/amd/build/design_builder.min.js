/**
 * Drag-and-drop newsletter design builder.
 *
 * @module     local_zsk_local_newsletter/design_builder
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define([], function() {
    'use strict';

    var BLOCK_TYPES = [
        'logo', 'headline', 'body', 'text', 'image', 'button', 'spacer', 'divider', 'siteinfo'
    ];

    var state = {
        doc: null,
        strings: {},
        selectedId: null,
        dragId: null,
        syncing: false,
        manualHtml: false
    };

    /**
     * @param {string} type
     * @param {Object} [props]
     * @return {Object}
     */
    function makeBlock(type, props) {
        var id = 'b' + Math.random().toString(36).slice(2, 10) + Date.now().toString(36).slice(-4);
        var block = Object.assign({id: id, type: type}, props || {});
        switch (type) {
            case 'text':
                return Object.assign({
                    html: '<p>Statischer Text</p>',
                    color: '#333333',
                    size: 15,
                    align: 'left',
                    padding: '12px 28px'
                }, block);
            case 'image':
                return Object.assign({
                    url: '',
                    alt: '',
                    width: 552,
                    align: 'center',
                    padding: '12px 28px'
                }, block);
            case 'button':
                return Object.assign({
                    label: 'Mehr erfahren',
                    url: '{siteurl}',
                    bg: '#0d6efd',
                    color: '#ffffff',
                    align: 'center',
                    padding: '16px 28px'
                }, block);
            case 'spacer':
                return Object.assign({height: 16}, block);
            case 'divider':
                return Object.assign({color: '#eeeeee', padding: '8px 28px'}, block);
            case 'logo':
                return Object.assign({align: 'left', padding: '24px 28px 8px 28px'}, block);
            case 'headline':
                return Object.assign({
                    color: '#222222',
                    size: 22,
                    align: 'left',
                    padding: '8px 28px 16px 28px'
                }, block);
            case 'body':
                return Object.assign({
                    color: '#333333',
                    size: 15,
                    align: 'left',
                    padding: '0 28px 28px 28px'
                }, block);
            case 'siteinfo':
                return Object.assign({
                    color: '#777777',
                    size: 12,
                    align: 'left',
                    padding: '16px 28px 24px 28px',
                    borderTop: '1px solid #eeeeee'
                }, block);
            default:
                return block;
        }
    }

    /**
     * Escape HTML text.
     * @param {string} value
     * @return {string}
     */
    function esc(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    /**
     * @param {string} color
     * @return {string}
     */
    function sanitizeColor(color) {
        color = String(color || '').trim();
        return /^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/.test(color) ? color : '#333333';
    }

    /**
     * @param {string} url
     * @return {string}
     */
    function sanitizeUrl(url) {
        url = String(url || '').trim();
        if (url === '{siteurl}' || url === '{logourl}') {
            return url;
        }
        if (/^https?:\/\//i.test(url)) {
            return url;
        }
        return '';
    }

    /**
     * Render one block row for e-mail HTML.
     * @param {Object} block
     * @param {string} font
     * @return {string}
     */
    function renderBlock(block, font) {
        var type = block.type;
        var padding = esc(block.padding || '12px 28px');
        var align = ['left', 'center', 'right'].indexOf(block.align) >= 0 ? block.align : 'left';
        var color;
        var size;
        var inner;

        if (type === 'spacer') {
            var height = Math.max(4, Math.min(120, parseInt(block.height, 10) || 16));
            return '<tr><td style="height:' + height + 'px;line-height:' + height +
                'px;font-size:0;">&nbsp;</td></tr>\n';
        }

        if (type === 'siteinfo') {
            color = esc(sanitizeColor(block.color || '#777777'));
            size = parseInt(block.size, 10) || 12;
            var border = esc(block.borderTop || '1px solid #eeeeee');
            return '<tr><td align="' + align + '" style="padding:' + padding +
                ';font-family:' + esc(font) + ';font-size:' + size +
                'px;line-height:1.4;color:' + color + ';border-top:' + border +
                ';">{sitename}<br>{siteurl}</td></tr>\n';
        }

        switch (type) {
            case 'logo':
                inner = '{logo}';
                break;
            case 'headline':
                color = esc(sanitizeColor(block.color || '#222222'));
                size = parseInt(block.size, 10) || 22;
                inner = '<h1 style="margin:0;font-family:' + esc(font) + ';font-size:' + size +
                    'px;line-height:1.3;color:' + color + ';">{headline}</h1>';
                break;
            case 'body':
                color = esc(sanitizeColor(block.color || '#333333'));
                size = parseInt(block.size, 10) || 15;
                inner = '<div style="font-family:' + esc(font) + ';font-size:' + size +
                    'px;line-height:1.5;color:' + color + ';">{body}</div>';
                break;
            case 'text':
                color = esc(sanitizeColor(block.color || '#333333'));
                size = parseInt(block.size, 10) || 15;
                inner = '<div style="font-family:' + esc(font) + ';font-size:' + size +
                    'px;line-height:1.5;color:' + color + ';">' + (block.html || '') + '</div>';
                break;
            case 'image':
                if (!String(block.url || '').trim()) {
                    inner = '<span style="font-family:' + esc(font) +
                        ';font-size:12px;color:#999999;">[Bild-URL fehlt]</span>';
                } else {
                    var imgw = Math.max(40, Math.min(800, parseInt(block.width, 10) || 552));
                    inner = '<img src="' + esc(sanitizeUrl(block.url)) + '" alt="' + esc(block.alt || '') +
                        '" width="' + imgw +
                        '" style="display:block;max-width:100%;height:auto;border:0;" />';
                }
                break;
            case 'button':
                inner = '<a href="' + esc(sanitizeUrl(block.url || '{siteurl}')) +
                    '" style="display:inline-block;background:' + esc(sanitizeColor(block.bg || '#0d6efd')) +
                    ';color:' + esc(sanitizeColor(block.color || '#ffffff')) +
                    ';font-family:' + esc(font) +
                    ';font-size:15px;font-weight:bold;text-decoration:none;padding:12px 22px;border-radius:4px;">' +
                    esc(block.label || 'Button') + '</a>';
                break;
            case 'divider':
                inner = '<hr style="border:none;border-top:1px solid ' +
                    esc(sanitizeColor(block.color || '#eeeeee')) + ';margin:0;" />';
                break;
            default:
                return '';
        }

        return '<tr><td align="' + align + '" style="padding:' + padding + ';">' + inner + '</td></tr>\n';
    }

    /**
     * @param {Object} doc
     * @return {string}
     */
    function renderHtml(doc) {
        var s = doc.settings || {};
        var width = Math.max(320, Math.min(800, parseInt(s.contentWidth, 10) || 600));
        var font = s.fontFamily || 'Arial,Helvetica,sans-serif';
        var outer = sanitizeColor(s.outerBg || '#f5f5f5');
        var content = sanitizeColor(s.contentBg || '#ffffff');
        var rows = (doc.blocks || []).map(function(block) {
            return renderBlock(block, font);
        }).join('');

        return '<!DOCTYPE html>\n<html lang="de">\n<head><meta charset="utf-8"><title>{headline}</title></head>\n' +
            '<body style="margin:0;padding:0;background:' + esc(outer) + ';">\n' +
            '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:' +
            esc(outer) + ';">\n<tr><td align="center" style="padding:24px 12px;">\n' +
            '<table role="presentation" width="' + width + '" cellpadding="0" cellspacing="0" style="max-width:' +
            width + 'px;width:100%;background:' + esc(content) + ';border-collapse:collapse;">\n' +
            rows +
            '</table>\n</td></tr>\n</table>\n</body>\n</html>';
    }

    /**
     * Apply sample placeholders for live preview.
     * @param {string} html
     * @param {Object} samples
     * @return {string}
     */
    function applyPreview(html, samples) {
        var logo = samples.logourl
            ? '<img src="' + esc(samples.logourl) + '" alt="Logo" style="max-width:200px;height:auto;border:0;" />'
            : '<span style="font-family:Arial,sans-serif;color:#999;">[Logo]</span>';

        return html
            .replace(/\{headline\}|\{\{headline\}\}/g, esc(samples.headline || ''))
            .replace(/\{body\}|\{\{body\}\}/g, samples.body || '')
            .replace(/\{sitename\}|\{\{sitename\}\}/g, esc(samples.sitename || ''))
            .replace(/\{siteurl\}|\{\{siteurl\}\}/g, esc(samples.siteurl || ''))
            .replace(/\{logo\}|\{\{logo\}\}/g, logo)
            .replace(/\{logourl\}|\{\{logourl\}\}/g, esc(samples.logourl || ''));
    }

    /**
     * @param {string} type
     * @return {string}
     */
    function typeLabel(type) {
        return state.strings['block_' + type] || type;
    }

    /**
     * @param {Object} block
     * @return {string}
     */
    function blockSummary(block) {
        switch (block.type) {
            case 'text':
                return (block.html || '').replace(/<[^>]+>/g, ' ').trim().slice(0, 48) || '…';
            case 'button':
                return block.label || '';
            case 'image':
                return block.url || state.strings.block_image_empty || '';
            case 'spacer':
                return (block.height || 16) + 'px';
            default:
                return '';
        }
    }

    /**
     * Sync hidden fields and preview.
     * @param {HTMLElement} root
     * @param {Object} cfg
     */
    function syncOutputs(root, cfg) {
        var jsonField = document.getElementById(cfg.jsonFieldId);
        var htmlField = document.getElementById(cfg.htmlFieldId);
        var preview = document.getElementById(cfg.previewId);
        var html = renderHtml(state.doc);

        state.syncing = true;
        state.manualHtml = false;
        if (jsonField) {
            // Always keep the structured payload in the form, except while preserving legacy HTML
            // before the first builder edit (so Save does not overwrite a custom mask).
            if (!cfg.preserveHtml) {
                jsonField.value = JSON.stringify(state.doc);
            }
        }
        if (htmlField && !cfg.preserveHtml) {
            htmlField.value = html;
        }
        state.syncing = false;
        if (preview) {
            if (cfg.preserveHtml && htmlField) {
                preview.innerHTML = applyPreview(htmlField.value, cfg.samples || {});
            } else {
                preview.innerHTML = applyPreview(html, cfg.samples || {});
            }
        }
    }

    /**
     * @param {HTMLElement} root
     * @param {Object} cfg
     */
    function renderCanvas(root, cfg) {
        var list = root.querySelector('[data-role="block-list"]');
        if (!list) {
            return;
        }
        list.innerHTML = '';

        state.doc.blocks.forEach(function(block, index) {
            var item = document.createElement('div');
            item.className = 'local-zsk-nl-db-item' + (block.id === state.selectedId ? ' is-selected' : '');
            item.setAttribute('draggable', 'true');
            item.dataset.id = block.id;
            item.dataset.index = String(index);

            var summary = blockSummary(block);
            item.innerHTML =
                '<div class="local-zsk-nl-db-item-main">' +
                '<span class="local-zsk-nl-db-handle" title="' + esc(state.strings.drag_hint || '') + '">☰</span>' +
                '<span class="local-zsk-nl-db-type">' + esc(typeLabel(block.type)) + '</span>' +
                (summary ? '<span class="local-zsk-nl-db-summary">' + esc(summary) + '</span>' : '') +
                '</div>' +
                '<div class="local-zsk-nl-db-item-actions">' +
                '<button type="button" class="btn btn-sm btn-link" data-action="up" ' +
                (index === 0 ? 'disabled' : '') + '>↑</button>' +
                '<button type="button" class="btn btn-sm btn-link" data-action="down" ' +
                (index === state.doc.blocks.length - 1 ? 'disabled' : '') + '>↓</button>' +
                '<button type="button" class="btn btn-sm btn-link text-danger" data-action="remove">×</button>' +
                '</div>';

            item.addEventListener('click', function(e) {
                if (e.target.closest('[data-action]')) {
                    return;
                }
                state.selectedId = block.id;
                renderAll(root, cfg);
            });

            item.querySelectorAll('[data-action]').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var action = btn.getAttribute('data-action');
                    var idx = state.doc.blocks.findIndex(function(b) {
                        return b.id === block.id;
                    });
                    if (idx < 0) {
                        return;
                    }
                    if (action === 'remove') {
                        state.doc.blocks.splice(idx, 1);
                        if (state.selectedId === block.id) {
                            state.selectedId = state.doc.blocks[0] ? state.doc.blocks[0].id : null;
                        }
                    } else if (action === 'up' && idx > 0) {
                        var prev = state.doc.blocks[idx - 1];
                        state.doc.blocks[idx - 1] = state.doc.blocks[idx];
                        state.doc.blocks[idx] = prev;
                    } else if (action === 'down' && idx < state.doc.blocks.length - 1) {
                        var next = state.doc.blocks[idx + 1];
                        state.doc.blocks[idx + 1] = state.doc.blocks[idx];
                        state.doc.blocks[idx] = next;
                    }
                    renderAll(root, cfg);
                });
            });

            item.addEventListener('dragstart', function(e) {
                state.dragId = block.id;
                item.classList.add('is-dragging');
                if (e.dataTransfer) {
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', block.id);
                }
            });
            item.addEventListener('dragend', function() {
                state.dragId = null;
                item.classList.remove('is-dragging');
                list.querySelectorAll('.is-dragover').forEach(function(el) {
                    el.classList.remove('is-dragover');
                });
            });
            item.addEventListener('dragover', function(e) {
                e.preventDefault();
                item.classList.add('is-dragover');
            });
            item.addEventListener('dragleave', function() {
                item.classList.remove('is-dragover');
            });
            item.addEventListener('drop', function(e) {
                e.preventDefault();
                item.classList.remove('is-dragover');
                var fromId = state.dragId || (e.dataTransfer && e.dataTransfer.getData('text/plain'));
                if (!fromId || fromId === block.id) {
                    return;
                }
                var fromIdx = state.doc.blocks.findIndex(function(b) {
                    return b.id === fromId;
                });
                var toIdx = state.doc.blocks.findIndex(function(b) {
                    return b.id === block.id;
                });
                if (fromIdx < 0 || toIdx < 0) {
                    return;
                }
                var moved = state.doc.blocks.splice(fromIdx, 1)[0];
                state.doc.blocks.splice(toIdx, 0, moved);
                renderAll(root, cfg);
            });

            list.appendChild(item);
        });
    }

    /**
     * @param {Object} block
     * @param {HTMLElement} form
     * @param {HTMLElement} root
     * @param {Object} cfg
     */
    function bindField(form, name, block, root, cfg, cast) {
        var el = form.querySelector('[name="' + name + '"]');
        if (!el) {
            return;
        }
        el.value = block[name] == null ? '' : block[name];
        el.addEventListener('input', function() {
            block[name] = cast ? cast(el.value) : el.value;
            renderAll(root, cfg, false);
        });
        el.addEventListener('change', function() {
            block[name] = cast ? cast(el.value) : el.value;
            renderAll(root, cfg);
        });
    }

    /**
     * @param {HTMLElement} root
     * @param {Object} cfg
     */
    function renderInspector(root, cfg) {
        var panel = root.querySelector('[data-role="inspector"]');
        if (!panel) {
            return;
        }
        var block = state.doc.blocks.find(function(b) {
            return b.id === state.selectedId;
        });
        if (!block) {
            panel.innerHTML = '<p class="text-muted">' + esc(state.strings.select_block || '') + '</p>';
            return;
        }

        var html = '<h4 class="h6">' + esc(typeLabel(block.type)) + '</h4><div class="local-zsk-nl-db-fields">';

        function field(label, name, type, attrs) {
            attrs = attrs || '';
            if (type === 'textarea') {
                html += '<div class="mb-2"><label class="form-label">' + esc(label) +
                    '</label><textarea class="form-control form-control-sm" name="' + name + '" rows="4" ' +
                    attrs + '></textarea></div>';
            } else {
                html += '<div class="mb-2"><label class="form-label">' + esc(label) +
                    '</label><input class="form-control form-control-sm" type="' + type +
                    '" name="' + name + '" ' + attrs + ' /></div>';
            }
        }

        function select(label, name, options) {
            html += '<div class="mb-2"><label class="form-label">' + esc(label) +
                '</label><select class="form-control form-control-sm" name="' + name + '">';
            options.forEach(function(opt) {
                html += '<option value="' + esc(opt) + '">' + esc(state.strings['align_' + opt] || opt) +
                    '</option>';
            });
            html += '</select></div>';
        }

        switch (block.type) {
            case 'logo':
                select(state.strings.field_align, 'align', ['left', 'center', 'right']);
                field(state.strings.field_padding, 'padding', 'text');
                html += '<p class="small text-muted">' + esc(state.strings.help_logo || '') + '</p>';
                break;
            case 'headline':
            case 'body':
            case 'siteinfo':
                select(state.strings.field_align, 'align', ['left', 'center', 'right']);
                field(state.strings.field_color, 'color', 'color');
                field(state.strings.field_size, 'size', 'number', 'min="10" max="48"');
                field(state.strings.field_padding, 'padding', 'text');
                if (block.type === 'siteinfo') {
                    field(state.strings.field_bordertop, 'borderTop', 'text');
                }
                break;
            case 'text':
                field(state.strings.field_html, 'html', 'textarea');
                select(state.strings.field_align, 'align', ['left', 'center', 'right']);
                field(state.strings.field_color, 'color', 'color');
                field(state.strings.field_size, 'size', 'number', 'min="10" max="48"');
                field(state.strings.field_padding, 'padding', 'text');
                break;
            case 'image':
                field(state.strings.field_url, 'url', 'text');
                field(state.strings.field_alt, 'alt', 'text');
                field(state.strings.field_width, 'width', 'number', 'min="40" max="800"');
                select(state.strings.field_align, 'align', ['left', 'center', 'right']);
                field(state.strings.field_padding, 'padding', 'text');
                break;
            case 'button':
                field(state.strings.field_label, 'label', 'text');
                field(state.strings.field_url, 'url', 'text');
                field(state.strings.field_bg, 'bg', 'color');
                field(state.strings.field_color, 'color', 'color');
                select(state.strings.field_align, 'align', ['left', 'center', 'right']);
                field(state.strings.field_padding, 'padding', 'text');
                break;
            case 'spacer':
                field(state.strings.field_height, 'height', 'number', 'min="4" max="120"');
                break;
            case 'divider':
                field(state.strings.field_color, 'color', 'color');
                field(state.strings.field_padding, 'padding', 'text');
                break;
        }

        html += '</div>';
        panel.innerHTML = html;

        var form = panel;
        bindField(form, 'align', block, root, cfg);
        bindField(form, 'padding', block, root, cfg);
        bindField(form, 'color', block, root, cfg);
        bindField(form, 'size', block, root, cfg, function(v) {
            return parseInt(v, 10) || 15;
        });
        bindField(form, 'html', block, root, cfg);
        bindField(form, 'url', block, root, cfg);
        bindField(form, 'alt', block, root, cfg);
        bindField(form, 'width', block, root, cfg, function(v) {
            return parseInt(v, 10) || 552;
        });
        bindField(form, 'label', block, root, cfg);
        bindField(form, 'bg', block, root, cfg);
        bindField(form, 'height', block, root, cfg, function(v) {
            return parseInt(v, 10) || 16;
        });
        bindField(form, 'borderTop', block, root, cfg);
    }

    /**
     * @param {HTMLElement} root
     * @param {Object} cfg
     * @param {boolean} [full=true]
     */
    function renderAll(root, cfg, full) {
        if (full !== false) {
            renderCanvas(root, cfg);
            renderInspector(root, cfg);
        } else {
            // Lightweight: refresh summaries via canvas, keep inspector focus.
            renderCanvas(root, cfg);
        }
        syncOutputs(root, cfg);
    }

    /**
     * @param {HTMLElement} root
     * @param {Object} cfg
     */
    function bindPalette(root, cfg) {
        root.querySelectorAll('[data-add-block]').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var type = btn.getAttribute('data-add-block');
                if (BLOCK_TYPES.indexOf(type) < 0) {
                    return;
                }
                // Only one headline/body/logo/siteinfo keeps compose semantics clear, but allow duplicates.
                var block = makeBlock(type);
                state.doc.blocks.push(block);
                state.selectedId = block.id;
                renderAll(root, cfg);
            });
        });
    }

    /**
     * @param {HTMLElement} root
     * @param {Object} cfg
     */
    function bindSettings(root, cfg) {
        var settings = root.querySelector('[data-role="settings"]');
        if (!settings) {
            return;
        }
        ['outerBg', 'contentBg', 'contentWidth', 'fontFamily'].forEach(function(name) {
            var el = settings.querySelector('[name="' + name + '"]');
            if (!el) {
                return;
            }
            el.value = state.doc.settings[name] == null ? '' : state.doc.settings[name];
            el.addEventListener('input', function() {
                if (name === 'contentWidth') {
                    state.doc.settings[name] = parseInt(el.value, 10) || 600;
                } else {
                    state.doc.settings[name] = el.value;
                }
                syncOutputs(root, cfg);
            });
        });
    }

    /**
     * @param {HTMLElement} root
     * @param {Object} cfg
     */
    function bindAdvancedToggle(root, cfg) {
        var toggle = root.querySelector('[data-role="toggle-html"]');
        var advanced = document.getElementById(cfg.advancedId);
        if (!toggle || !advanced) {
            return;
        }
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            advanced.classList.toggle('d-none');
            toggle.setAttribute('aria-expanded', advanced.classList.contains('d-none') ? 'false' : 'true');
        });
    }

    /**
     * Move form bits into builder chrome and honour manual HTML edits.
     *
     * @param {Object} cfg
     */
    function prepareDom(cfg) {
        var advanced = document.getElementById(cfg.advancedId);
        var htmlGroup = document.getElementById('fitem_id_design_html');
        if (advanced && htmlGroup && htmlGroup.parentElement !== advanced) {
            advanced.appendChild(htmlGroup);
        }

        var htmlField = document.getElementById(cfg.htmlFieldId);
        var jsonField = document.getElementById(cfg.jsonFieldId);
        if (htmlField && jsonField) {
            htmlField.addEventListener('input', function() {
                if (state.syncing) {
                    return;
                }
                state.manualHtml = true;
                // Keep last builder JSON; PHP prefers design_blocks when present.
                var preview = document.getElementById(cfg.previewId);
                if (preview) {
                    preview.innerHTML = applyPreview(htmlField.value, cfg.samples || {});
                }
            });
        }

        // Ensure builder state is written into the form right before save.
        var form = jsonField ? jsonField.form : (htmlField ? htmlField.form : null);
        if (form && !form.dataset.zskNlBuilderSubmitBound) {
            form.dataset.zskNlBuilderSubmitBound = '1';
            form.addEventListener('submit', function() {
                cfg.preserveHtml = false;
                state.manualHtml = false;
                var root = document.getElementById(cfg.rootId);
                syncOutputs(root, cfg);
            });
        }
    }

    /**
     * Initialize builder.
     *
     * @param {Object} cfg
     */
    function init(cfg) {
        var root = document.getElementById(cfg.rootId);
        if (!root) {
            return;
        }

        prepareDom(cfg);
        state.strings = cfg.strings || {};
        try {
            state.doc = typeof cfg.document === 'string' ? JSON.parse(cfg.document) : cfg.document;
        } catch (e) {
            state.doc = null;
        }
        if (!state.doc || !Array.isArray(state.doc.blocks)) {
            state.doc = {
                version: 1,
                settings: {
                    outerBg: '#f5f5f5',
                    contentBg: '#ffffff',
                    contentWidth: 600,
                    fontFamily: 'Arial,Helvetica,sans-serif'
                },
                blocks: [
                    makeBlock('logo'),
                    makeBlock('headline'),
                    makeBlock('body'),
                    makeBlock('siteinfo')
                ]
            };
        }
        if (!state.doc.settings) {
            state.doc.settings = {
                outerBg: '#f5f5f5',
                contentBg: '#ffffff',
                contentWidth: 600,
                fontFamily: 'Arial,Helvetica,sans-serif'
            };
        }

        state.selectedId = state.doc.blocks[0] ? state.doc.blocks[0].id : null;

        bindPalette(root, cfg);
        bindSettings(root, cfg);
        bindAdvancedToggle(root, cfg);

        // First real builder edit adopts the canvas and ends legacy-HTML preserve mode.
        var adopt = function(e) {
            if (!cfg.preserveHtml) {
                return;
            }
            if (e && e.target && e.target.closest && e.target.closest('[data-role="toggle-html"]')) {
                return;
            }
            cfg.preserveHtml = false;
            syncOutputs(root, cfg);
        };
        root.querySelectorAll('[data-add-block]').forEach(function(btn) {
            btn.addEventListener('click', adopt, true);
        });
        var list = root.querySelector('[data-role="block-list"]');
        if (list) {
            list.addEventListener('click', adopt, true);
            list.addEventListener('drop', adopt, true);
        }
        var side = root.querySelector('.local-zsk-nl-db-side');
        if (side) {
            side.addEventListener('input', adopt, true);
            side.addEventListener('change', adopt, true);
        }

        renderAll(root, cfg);
    }

    return {
        init: init
    };
});
