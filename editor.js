(() => {
	'use strict';
	const cfg = window.hibeBlocks['hib-quick-faq'];
	const text = window.hibQuickFAQStrings;
	const { createElement: el, Fragment } = wp.element;
	const { InnerBlocks, InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, TextControl, SelectControl, ToggleControl, Button } = wp.components;
	const { createBlock, registerBlockType } = wp.blocks;
	const item = 'hib/quick-faq-item';
	const dimensions = {__next40pxDefaultSize:true,__nextHasNoMarginBottom:true};
	const save = () => el(InnerBlocks.Content);
	const icon = el('img',{src:cfg.icon,width:24,height:24,alt:''});
	const inputTypes = {number:'number',checkbox:'boolean'};
	const schema = Object.fromEntries(Object.entries(cfg.fields).map(([key,f])=>[key,{type:inputTypes[f.type] || 'string'}]));
	registerBlockType(cfg.name, {
		apiVersion:3, title:cfg.title, category:'widgets', icon, template:[[item,{},[['core/paragraph']]]], attributes:schema, supports:{html:false},
		edit({attributes,setAttributes,clientId}) {
			const s = {...cfg.defaults, ...attributes};
			const groups = new Map();
			for (const [key,field] of Object.entries(cfg.fields)) {
				if (['items','source','index'].includes(key)) continue;
				const group = field.group || cfg.title;
				if (!groups.has(group)) groups.set(group,[]);
				const control = {key,label:field.label,help:field.help,...dimensions,onChange:v=>{
					const value = field.type === 'number' ? (v === '' ? undefined : Number(v)) : v;
					setAttributes({...(key === 'design' ? cfg.presets[value] : {}),[key]:value});
				}};
				let node;
				if (field.type === 'select') {
					node = el(SelectControl,{...control,value:s[key],options:Object.entries(field.options).map(([value,label])=>({value,label}))});
				} else if (field.type === 'checkbox') {
					node = el(ToggleControl,{...control,checked:Boolean(s[key])});
				} else {
					node = el(TextControl,{...control,type:field.type,value:s[key],min:field.min,max:field.max,step:field.step});
				}
				groups.get(group).push(node);
			}
			const add = () => {
				const block = createBlock(item,{},[createBlock('core/paragraph')]);
				wp.data.dispatch('core/block-editor').insertBlock(block, undefined, clientId);
			};
			const blockProps = useBlockProps({style:{
				padding:s.padding, borderRadius:s.radius, border:'1px solid '+s.accent,
				color:s.ink, backgroundColor:s.background, fontSize:s.size
			}});
			return el(Fragment,{},
				el(InspectorControls,{},...[...groups].map(([title,fields],i)=>el(PanelBody,{title,key:title,initialOpen:i===0},...fields))),
				el('div',blockProps,
					el('strong',{},s.title || cfg.title), el('p',{},text.editHint),
					el(InnerBlocks,{allowedBlocks:[item],renderAppender:false}),
					el(Button,{variant:'primary',onClick:add},text.add)
				)
			);
		},save
	});
	registerBlockType(item, {
		apiVersion:3, title:text.question, category:'widgets', parent:[cfg.name], template:[['core/paragraph']], icon:'editor-help',
		attributes:{question:{type:'string'},category:{type:'string'},anchorKey:{type:'string'}},
		supports:{html:false,reusable:false},
		edit({attributes:a, setAttributes, clientId}) {
			const dispatch = wp.data.dispatch('core/block-editor');
			const input = (key,label,help) => el(TextControl,{...dimensions,key,label,help,value:a[key] || '',onChange:v=>setAttributes({[key]:v})});
			return el('div',useBlockProps({style:{borderBlockStart:'1px solid currentColor',paddingBlock:'1rem'}}),
				input('question',text.question),input('category',text.category),
				el(InspectorControls,{},el(PanelBody,{title:text.question},input('anchorKey',text.anchor,text.anchorHint))),
				el(InnerBlocks,{
					allowedBlocks:['core/paragraph','core/heading','core/list','core/image','core/buttons','core/quote','core/code','core/table','core/gallery','core/separator'],
					renderAppender:InnerBlocks.ButtonBlockAppender
				}),
				el(Button,{variant:'tertiary',onClick:()=>dispatch.duplicateBlocks([clientId])},text.copy),
				el(Button,{variant:'tertiary',isDestructive:true,onClick:()=>dispatch.removeBlock(clientId)},text.remove)
			);
		},save
	});
})();
