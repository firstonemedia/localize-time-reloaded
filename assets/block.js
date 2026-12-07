/* GPL-2.0-only. Part of Localize Time Reloaded. */
(function (wp, fields) {
  'use strict';
  const el = wp.element.createElement;
  const attributes = {};
  for (const [key, field] of Object.entries(fields)) attributes[key] = {type: 'string', default: field.default};
  wp.blocks.registerBlockType('localize-time-reloaded/local-time', {
    apiVersion: 3,
    title: wp.i18n.__('Localize Time', 'localize-time-reloaded'),
    icon: 'clock', category: 'widgets', attributes,
    edit({attributes: values, setAttributes}) {
      return el('div', wp.blockEditor.useBlockProps(),
        el('strong', null, wp.i18n.__('Localize Time', 'localize-time-reloaded')),
        ...Object.entries(fields).map(([key, field]) => {
          const common = {key, label: field.label, value: values[key], onChange: value => setAttributes({[key]: value})};
          return field.options ? el(wp.components.SelectControl, {...common, options: Object.entries(field.options).map(([value, label]) => ({value, label}))}) : el(wp.components.TextControl, {...common, placeholder: field.placeholder});
        }),
        el('p', null, wp.i18n.__('Visitor-local times appear on the published page.', 'localize-time-reloaded')));
    },
    save() { return null; }
  });
})(window.wp, window.ltrFields);
