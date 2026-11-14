using BoardGames.Data;
using BoardGames.Models;
using BoardGames.Models.Dto;
using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Mvc;
using Microsoft.AspNetCore.Mvc.Rendering;

namespace BoardGames.Controllers.Admin;

[Authorize(Policy = "Administrator")]
[Route("Admin/[action]/{id?}")]
public class GamesController(ApplicationDbContext db) : Controller
{
    private const string GameFormView = "~/Views/Admin/GameForm.cshtml";

    [HttpGet("/Admin")]
    [HttpGet("/Admin/Index/{id?}")]
    public IActionResult Index()
    {
        return RedirectToAction("Games");
    }

    [HttpGet]
    public IActionResult Games()
    {
        var games = GamePreviewViewDto.FromGames(db.Games.OrderBy(game => game.Id)).ToList();
        return View("~/Views/Admin/Games.cshtml", games);
    }

    [HttpGet]
    public IActionResult CreateGame()
    {
        return ShowGameForm(new GameEditViewDto());
    }

    [HttpGet]
    public IActionResult EditGame(int id)
    {
        var game = db.Games.FirstOrDefault(game => game.Id == id);
        if (game == null)
        {
            return NotFound();
        }
        return ShowGameForm(new GameEditViewDto
        {
            Id = game.Id, Title = game.Title, CategoryId = game.CategoryId, Description = game.Description,
            MinPlayers = game.MinPlayers, MaxPlayers = game.MaxPlayers,
            MinMinutes = game.MinMinutes, MaxMinutes = game.MaxMinutes
        }, game);
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    [RequestSizeLimit(6 * 1024 * 1024)]
    public IActionResult SaveGame(GameEditViewDto model)
    {
        var game = model.Id == 0 ? new Game() : db.Games.Find(model.Id);
        if (game == null)
        {
            return NotFound();
        }
        if (model.Id == 0 && model.Image == null)
        {
            ModelState.AddModelError("Image", "Добавьте изображение игры");
        }
        var categoryId = model.CategoryId;
        if (categoryId != null && !db.Categories.Any(category => category.Id == categoryId))
        {
            ModelState.AddModelError("CategoryId", "Выберите категорию из списка");
        }
        byte[]? imageData = null;
        string? contentType = "image/png";
        if (model.Image != null)
        {
            using var stream = new MemoryStream();
            model.Image.CopyTo(stream);
            imageData = stream.ToArray();
        }
        if (!ModelState.IsValid)
        {
            return ShowGameForm(model, game);
        }
        
        game.Title = model.Title.Trim();
        game.CategoryId = model.CategoryId!.Value;
        game.Description = model.Description.Trim();
        game.MinPlayers = model.MinPlayers!.Value;
        game.MaxPlayers = model.MaxPlayers!.Value;
        game.MinMinutes = model.MinMinutes!.Value;
        game.MaxMinutes = model.MaxMinutes!.Value;
        if (imageData != null)
        {
            game.ImageData = imageData;
            game.ImageContentType = contentType;
            game.ImagePath = null;
        }
        if (model.Id == 0)
        {
            db.Games.Add(game);
        }
        db.SaveChanges();
        TempData["Status"] = "Карточка игры сохранена";
        return RedirectToAction("Games");
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult DeleteGame(int id)
    {
        var game = db.Games.Find(id);
        if (game == null)
        {
            return NotFound();
        }
        db.Games.Remove(game);
        db.SaveChanges();
        TempData["Status"] = "Игра удалена";
        return RedirectToAction("Games");
    }

    private IActionResult ShowGameForm(GameEditViewDto model, Game? game = null)
    {
        ViewData["Categories"] = new SelectList(db.Categories.OrderBy(category => category.Id).ToList(), "Id", "Name");
        if (game != null && ((game.ImageData != null && game.ImageContentType != null) || !string.IsNullOrEmpty(game.ImagePath)))
        {
            ViewData["GameImageUrl"] = Url.Action("GameImage", "Catalog", new { id = game.Id });
        }
        return View(GameFormView, model);
    }
}
