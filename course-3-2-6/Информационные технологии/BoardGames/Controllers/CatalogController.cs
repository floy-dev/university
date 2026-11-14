using BoardGames.Data;
using BoardGames.Models.Dto;
using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;

namespace BoardGames.Controllers;

[Route("Home/[action]/{id?}")]
public class CatalogController(ApplicationDbContext db) : Controller
{
    [HttpGet]
    public IActionResult Games(string? category, string? q = null)
    {
        var categories = db.Categories.OrderBy(item => item.Id).ToList();
        var query = GamePreviewViewDto.FromGames(db.Games);
        if (categories.Any(item => item.Name == category))
        {
            query = query.Where(game => game.Category == category);
        }
        else
        {
            category = null;
        }

        q = string.IsNullOrWhiteSpace(q) ? null : q.Trim();
        if (q != null)
        {
            var searchPattern = "%" + q.Replace("!", "!!").Replace("%", "!%").Replace("_", "!_") + "%";
            query = query.Where(game => EF.Functions.ILike(game.Title, searchPattern, "!"));
        }

        ViewData["Category"] = category;
        ViewData["Categories"] = categories;
        ViewData["GameSearch"] = q;
        return View("~/Views/Home/Games.cshtml", query.OrderBy(game => game.Id).ToList());
    }

    [HttpGet]
    [HttpHead]
    public IActionResult GameImage(int id)
    {
        var image = db.Games.Where(game => game.Id == id)
            .Select(game => new { game.ImageData, game.ImageContentType, game.ImagePath }).FirstOrDefault();
        if (image == null)
        {
            return NotFound();
        }
        if (image.ImageData != null && image.ImageContentType != null)
        {
            return File(image.ImageData, image.ImageContentType);
        }
        return string.IsNullOrEmpty(image.ImagePath) ? NotFound() : LocalRedirect(Url.Content(image.ImagePath));
    }
}
