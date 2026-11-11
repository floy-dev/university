using BoardGames.Data;
using BoardGames.Models;
using BoardGames.Models.Dto;
using Microsoft.AspNetCore.Authorization;
using Microsoft.AspNetCore.Mvc;

namespace BoardGames.Controllers.Admin;

[Authorize(Policy = "Administrator")]
[Route("Admin/[action]/{id?}")]
public class SchedulesController(ApplicationDbContext db) : Controller
{
    private const string ScheduleFormView = "~/Views/Admin/ScheduleForm.cshtml";

    [HttpGet]
    public IActionResult Schedule()
    {
        return View("~/Views/Admin/Schedule.cshtml", db.Schedules.OrderBy(schedule => schedule.Id).ToList());
    }

    [HttpGet]
    public IActionResult CreateSchedule()
    {
        return View(ScheduleFormView, new ScheduleEditViewDto());
    }

    [HttpGet]
    public IActionResult EditSchedule(int id)
    {
        var schedule = db.Schedules.Find(id);
        if (schedule is null)
        {
            return NotFound();
        }

        return View(ScheduleFormView, new ScheduleEditViewDto
        {
            Id = schedule.Id,
            Name = schedule.Name,
            Day = schedule.Day,
            Time = schedule.Time,
            Level = schedule.Level
        });
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult SaveSchedule(ScheduleEditViewDto model)
    {
        if (!ModelState.IsValid)
        {
            return View(ScheduleFormView, model);
        }

        var schedule = model.Id == 0 ? new Schedule() : db.Schedules.Find(model.Id);
        if (schedule is null)
        {
            return NotFound();
        }

        schedule.Name = model.Name.Trim();
        schedule.Day = model.Day.Trim();
        schedule.Time = model.Time.Trim();
        schedule.Level = model.Level.Trim();

        if (model.Id == 0)
        {
            db.Schedules.Add(schedule);
        }

        db.SaveChanges();
        TempData["Status"] = "Встреча сохранена";
        return RedirectToAction("Schedule");
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult DeleteSchedule(int id)
    {
        var schedule = db.Schedules.Find(id);
        if (schedule is null)
        {
            return NotFound();
        }

        db.Schedules.Remove(schedule);
        db.SaveChanges();
        TempData["Status"] = "Встреча удалена";
        return RedirectToAction("Schedule");
    }
}
