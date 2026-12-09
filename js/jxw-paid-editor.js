(function (wp) {
	'use strict';

	if (!wp || !wp.plugins || !wp.element || !wp.data || !wp.components) {
		return;
	}

	const Panel = (wp.editor && wp.editor.PluginDocumentSettingPanel)
		|| (wp.editPost && wp.editPost.PluginDocumentSettingPanel);

	if (!Panel) {
		return;
	}

	const { createElement, useState } = wp.element;
	const { registerPlugin } = wp.plugins;
	const { SelectControl } = wp.components;
	const { useSelect, useDispatch } = wp.data;
	const settings = window.jxwPaidEditor || {};
	const optionLabels = Array.isArray(settings.options) ? settings.options : [];
	const postTypes = Array.isArray(settings.postTypes) ? settings.postTypes : [];

	/**
	 * Sidebar dropdown for the ad subscription index.
	 *
	 * The first paint uses the PHP-resolved index so an old boolean "1"
	 * still shows the legacy plan name. A choice is written only after a change.
	 */
	function PaidPanel() {
		const postType = useSelect(function (select) {
			return select('core/editor').getCurrentPostType();
		}, []);
		const { editPost } = useDispatch('core/editor');
		const resolved = parseInt(settings.resolvedIndex, 10);
		const [picked, setPicked] = useState(Number.isNaN(resolved) ? 0 : resolved);

		if (postTypes.indexOf(postType) === -1) {
			return null;
		}

		const choices = optionLabels.map(function (label, index) {
			return {
				label: label,
				value: String(index),
			};
		});

		return createElement(
			Panel,
			{
				name: 'jxw-paid',
				title: settings.title || 'Annonceabonnement',
				className: 'jxw-paid-panel',
			},
			createElement(SelectControl, {
				label: settings.label || 'Annonceabonnement',
				value: String(picked),
				options: choices,
				help: settings.help || '',
				onChange: function (next) {
					const index = parseInt(next, 10);
					const safeIndex = Number.isNaN(index) ? 0 : index;
					setPicked(safeIndex);
					const latest = wp.data.select('core/editor').getEditedPostAttribute('meta') || {};
					editPost({
						meta: Object.assign({}, latest, { jxw_paid: safeIndex }),
					});
				},
			})
		);
	}

	registerPlugin('jxw-paid-subscription', {
		render: PaidPanel,
	});
})(window.wp);
