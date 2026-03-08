const C3 = self.C3;
self.C3_GetObjectRefTable = function () {
	return [
		C3.Plugins.TiledBg,
		C3.Plugins.Sprite,
		C3.Plugins.Spritefont2,
		C3.Plugins.Browser,
		C3.Plugins.System.Cnds.IsGroupActive,
		C3.Plugins.System.Cnds.OnLayoutStart,
		C3.Plugins.System.Cnds.CompareVar,
		C3.Plugins.System.Exps.viewportwidth,
		C3.Plugins.System.Acts.SetVar,
		C3.Plugins.System.Exps.viewportheight,
		C3.Plugins.TiledBg.Acts.SetPos,
		C3.Plugins.System.Exps.layoutwidth,
		C3.Plugins.System.Exps.layoutheight,
		C3.Plugins.TiledBg.Acts.SetSize,
		C3.Plugins.Sprite.Acts.SetPos,
		C3.Plugins.Browser.Cnds.IsPortraitLandscape,
		C3.Plugins.Sprite.Acts.SetAnimFrame,
		C3.Plugins.System.Exps.viewporttop,
		C3.Plugins.Sprite.Acts.SetScale,
		C3.Plugins.Spritefont2.Acts.SetScale,
		C3.Plugins.Sprite.Exps.Width,
		C3.Plugins.System.Exps.viewportright,
		C3.Plugins.Sprite.Acts.SetPosToObject,
		C3.Plugins.Spritefont2.Acts.SetPosToObject
	];
};
self.C3_JsPropNameTable = [
	{Bg: 0},
	{BtnReset: 0},
	{BtnPause: 0},
	{Panel: 0},
	{txtScore: 0},
	{txtBest: 0},
	{Browser: 0},
	{Pool: 0},
	{ScreenWidthValue: 0},
	{ScreenHeightValue: 0}
];

self.InstanceType = {
	Bg: class extends self.ITiledBackgroundInstance {},
	BtnReset: class extends self.ISpriteInstance {},
	BtnPause: class extends self.ISpriteInstance {},
	Panel: class extends self.ISpriteInstance {},
	txtScore: class extends self.ISpriteFontInstance {},
	txtBest: class extends self.ISpriteFontInstance {},
	Browser: class extends self.IInstance {},
	Pool: class extends self.ISpriteInstance {}
}