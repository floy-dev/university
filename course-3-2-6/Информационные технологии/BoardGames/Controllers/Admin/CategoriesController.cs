using BoardGames.Data;
using BoardGames.Models.Dto;
using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using Npgsql;

namespace BoardGames.Controllers.Admin;

[Authorize(Policy = "Administrator")]
[Route("Admin/[action]/{id?}")]
public class CategoriesController(ApplicationDbContext db) : Controller
{
    private const string CategoryFormView = "~/Views/Admin/CategoryForm.cshtml";

    [HttpGet]
    public IActionResult Categories()
    {
        return View("~/Views/Admin/Categories.cshtml", db.Categories.OrderBy(category => category.Id).ToList());
    }

    [HttpGet]
    public IActionResult EditCategory(int id)
    {
        var category = db.Categories.Find(id);
        if (category == null)
        {
            return NotFound();
        }

        return View(CategoryFormView, new CategoryEditViewDto { Id = category.Id, Name = category.Name });
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult SaveCategory(CategoryEditViewDto model)
    {
        if (!ModelState.IsValid)
        {
            return View(CategoryFormView, model);
        }

        var category = db.Categories.Find(model.Id);
        if (category == null)
        {
            return NotFound();
        }

        category.Name = model.Name.Trim();
        try
        {
            db.SaveChanges();
        }
        catch (DbUpdateException exception) when ((exception.InnerException as PostgresException) != null)
        {
            ModelState.AddModelError("Name", "Категория с таким названием уже есть");
            return View(CategoryFormView, model);
        }

        TempData["Status"] = "Название категории сохранено";
        return RedirectToAction("Categories");
    }
}
