using System.ComponentModel.DataAnnotations;

namespace BoardGames.Models.Dto;

public class ScheduleEditViewDto
{
    public int Id { get; set; }

    [Required(ErrorMessage = "Укажите название встречи")]
    [StringLength(100, ErrorMessage = "Название должно содержать не более 100 символов")]
    public string Name { get; set; } = "";

    [Required(ErrorMessage = "Укажите день встречи")]
    [StringLength(20, ErrorMessage = "День должен содержать не более 20 символов")]
    public string Day { get; set; } = "";

    [Required(ErrorMessage = "Укажите время встречи")]
    [StringLength(20, ErrorMessage = "Время должно содержать не более 20 символов")]
    public string Time { get; set; } = "";

    [Required(ErrorMessage = "Укажите, кому подойдёт встреча")]
    [StringLength(50, ErrorMessage = "Поле должно содержать не более 50 символов")]
    public string Level { get; set; } = "";
}
