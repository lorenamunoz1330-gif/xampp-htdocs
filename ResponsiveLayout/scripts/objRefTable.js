const C3 = self.C3;
self.C3_GetObjectRefTable = function () {
	return [
		C3.Plugins.TiledBg,
		C3.Plugins.Sprite,
		C3.Behaviors.Platform,
		C3.Behaviors.scrollto,
		C3.Behaviors.solid,
		C3.Plugins.System.Cnds.OnLayoutStart,
		C3.Plugins.Sprite.Acts.SetInstanceVar,
		C3.Plugins.Sprite.Exps.X,
		C3.Plugins.Sprite.Exps.Y,
		C3.Plugins.System.Cnds.EveryTick,
		C3.Plugins.TiledBg.Acts.SetImageOffsetX,
		C3.Plugins.TiledBg.Exps.ImageOffsetX,
		C3.Plugins.System.Exps.dt,
		C3.Plugins.System.Cnds.PickByComparison,
		C3.Plugins.System.Exps.find,
		C3.Plugins.Sprite.Acts.SetX,
		C3.Plugins.System.Exps.viewportleft,
		C3.Plugins.Sprite.Exps.LayerName,
		C3.Plugins.System.Exps.viewportright,
		C3.Plugins.System.Exps.originalwindowwidth,
		C3.Plugins.Sprite.Acts.SetY,
		C3.Plugins.System.Exps.viewporttop,
		C3.Plugins.System.Exps.viewportbottom,
		C3.Plugins.System.Exps.originalwindowheight
	];
};
self.C3_JsPropNameTable = [
	{TiledBackground: 0},
	{InicioX: 0},
	{InicioY: 0},
	{Align: 0},
	{responsive: 0},
	{noresponsive: 0},
	{Platform: 0},
	{ScrollTo: 0},
	{Player: 0},
	{Solid: 0},
	{ground: 0},
	{ResponsiveObjects: 0}
];

self.InstanceType = {
	TiledBackground: class extends self.ITiledBackgroundInstance {},
	responsive: class extends self.ISpriteInstance {},
	noresponsive: class extends self.ISpriteInstance {},
	Player: class extends self.ISpriteInstance {},
	ground: class extends self.ITiledBackgroundInstance {},
	ResponsiveObjects: class extends self.ISpriteInstance {}
}