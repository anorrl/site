local playerid, reason = ...
local player = game:GetService("Players"):GetPlayerByUserId(playerid)
if player then
	player:Kick(reason)
end