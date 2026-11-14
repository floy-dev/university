using BoardGames.Data;
using Microsoft.AspNetCore.Mvc;

namespace BoardGames.Controllers;

[Route("Home/[action]/{id?}")]
public class ScheduleController(ApplicationDbContext db) : Controller
{
    [HttpGet]
    public IActionResult Schedule()
    {
        var schedules = db.Schedules.OrderBy(schedule => schedule.Id).ToList();
        return View("~/Views/Home/Schedule.cshtml", schedules);
    }
}
